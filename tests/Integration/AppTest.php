<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\App;
use App\Auth;
use App\Http\Request;
use App\Http\Response;
use App\Repositories\LoginThrottle;
use App\Session;
use App\View;

/** Full request handling (routing, CSRF, sign-in, pages) against the real database. */
final class AppTest extends DatabaseTestCase
{
    private App $app;

    protected function setUp(): void
    {
        parent::setUp();
        $this->app = new App($this->db, new View(dirname(__DIR__, 2) . '/templates'));
    }

    /** @param array<string, string> $body */
    private function post(string $path, array $body = [], bool $withToken = true): Response
    {
        if ($withToken) {
            $body['_token'] = Session::csrfToken();
        }
        return $this->app->handle(new Request('POST', $path, [], $body, ['REMOTE_ADDR' => '203.0.113.9']));
    }

    /** @param array<string, string> $query */
    private function get(string $path, array $query = []): Response
    {
        return $this->app->handle(new Request('GET', $path, $query, [], ['REMOTE_ADDR' => '203.0.113.9']));
    }

    private function signIn(): void
    {
        $response = $this->post('/login', ['email' => 'demo@culinaryknives.com', 'password' => 'sharpknives']);
        self::assertSame(303, $response->status);
    }

    public function testPagesRequireSignIn(): void
    {
        self::assertSame('/login', $this->get('/products')->headers['Location'] ?? null);
        self::assertSame(401, $this->get('/api/stats')->status);
    }

    public function testSignInFlow(): void
    {
        self::assertSame(200, $this->get('/login')->status);

        $wrong = $this->post('/login', ['email' => 'demo@culinaryknives.com', 'password' => 'nope']);
        self::assertSame(422, $wrong->status);
        self::assertFalse(Auth::check());

        $this->signIn();
        self::assertTrue(Auth::check());
        self::assertSame('Alex', Auth::user()['firstName'] ?? null);

        $dashboard = $this->get('/');
        self::assertSame(200, $dashboard->status);
        self::assertStringContainsString('Inventory by category', $dashboard->body);
    }

    public function testFormsWithoutAValidCsrfTokenAreRejected(): void
    {
        $response = $this->post('/login', ['email' => 'demo@culinaryknives.com', 'password' => 'sharpknives'], withToken: false);
        self::assertSame(303, $response->status);
        self::assertFalse(Auth::check());
    }

    public function testLegacySha256PasswordIsUpgradedOnSignIn(): void
    {
        $this->db->exec("INSERT INTO CulinaryKnifeSetManagers (emailAddress, password, pronouns, firstName, lastName, dateCreated)
                         VALUES ('john@culinaryknives.com', SHA2('securePass123', 256), 'He/Him', 'John', 'Doe', NOW())");

        $response = $this->post('/login', ['email' => 'John@CulinaryKnives.com', 'password' => 'securePass123']);
        self::assertSame(303, $response->status);

        $stored = (string) $this->db->query("SELECT password FROM CulinaryKnifeSetManagers WHERE emailAddress = 'john@culinaryknives.com'")->fetchColumn();
        self::assertStringStartsWith('$2y$', $stored, 'hash upgraded to bcrypt');
        self::assertTrue(password_verify('securePass123', $stored));
    }

    public function testRepeatedFailuresLockTheAccountTemporarily(): void
    {
        for ($i = 0; $i < LoginThrottle::MAX_PER_EMAIL; $i++) {
            $this->post('/login', ['email' => 'demo@culinaryknives.com', 'password' => 'guess' . $i]);
        }
        $locked = $this->post('/login', ['email' => 'demo@culinaryknives.com', 'password' => 'sharpknives']);
        self::assertSame(429, $locked->status);
        self::assertFalse(Auth::check());
    }

    public function testStatsApi(): void
    {
        $this->signIn();
        $response = $this->get('/api/stats');
        self::assertSame(200, $response->status);
        $json = json_decode($response->body, true, flags: JSON_THROW_ON_ERROR);
        self::assertSame(24, $json['products']);
        self::assertSame(1425.76, $json['listTotal']);
    }

    public function testProductPages(): void
    {
        $this->signIn();
        self::assertStringContainsString('Gyuto 210mm', $this->get('/products/1003')->body);
        self::assertSame(404, $this->get('/products/424242')->status);
        self::assertStringContainsString('Showing 1–10 of 24', $this->get('/products')->body);
        self::assertStringContainsString('9003', $this->get('/products/new')->body, 'suggests the next free id');
    }

    public function testCreatingAProductValidatesAgainstTheDatabase(): void
    {
        $this->signIn();
        $response = $this->post('/products', [
            'ProductID' => '1000', 'ProductCode' => 'CHF8', 'ProductName' => 'Dup', 'Description' => 'x',
            'BladeMaterial' => 'x', 'CategoryID' => '12345', 'WholesalePrice' => '1', 'ListPrice' => '2',
        ]);
        self::assertSame(422, $response->status);
        self::assertStringContainsString('A product with this ID already exists.', $response->body);
        self::assertStringContainsString('Another product already uses this code.', $response->body);
        self::assertStringContainsString('Choose a category from the list.', $response->body);
    }

    public function testCsvExport(): void
    {
        $this->signIn();
        $response = $this->get('/products/export.csv', ['category' => '600']);
        self::assertStringStartsWith('text/csv', $response->headers['Content-Type'] ?? '');
        $rows = array_map('str_getcsv', array_filter(explode("\n", $response->body)));
        self::assertSame('Product ID', $rows[0][0]);
        self::assertCount(3, $rows, 'header + two cleavers');
    }

    public function testCsvExportNeutralisesSpreadsheetFormulas(): void
    {
        $this->signIn();
        $this->db->exec("INSERT INTO CulinaryKnifeProducts VALUES (9200, 'EVIL', '=HYPERLINK(\"x\")', 'd', 'm', 100, 1, 2, NOW())");
        $body = $this->get('/products/export.csv', ['q' => 'EVIL'])->body;
        self::assertStringContainsString("'=HYPERLINK", $body);
    }

    public function testCategoryInUseCannotBeDeleted(): void
    {
        $this->signIn();
        Session::takeFlashes(); // discard the welcome message
        $response = $this->post('/categories/100/delete');
        self::assertSame('/categories/100', $response->headers['Location'] ?? null);
        self::assertStringContainsString('still has 4 products', Session::takeFlashes()[0]['message'] ?? '');
    }

    public function testChangePassword(): void
    {
        $this->signIn();
        $bad = $this->post('/account/password', ['current_password' => 'wrong', 'new_password' => 'short', 'confirm_password' => 'x']);
        self::assertSame(422, $bad->status);

        $ok = $this->post('/account/password', ['current_password' => 'sharpknives', 'new_password' => 'even-sharper', 'confirm_password' => 'even-sharper']);
        self::assertSame(303, $ok->status);
        $stored = (string) $this->db->query("SELECT password FROM CulinaryKnifeSetManagers WHERE emailAddress = 'demo@culinaryknives.com'")->fetchColumn();
        self::assertTrue(password_verify('even-sharper', $stored));
    }

    public function testSignOut(): void
    {
        $this->signIn();
        self::assertSame(405, $this->get('/logout')->status, 'sign-out needs a POST with a CSRF token');
        $this->post('/logout');
        self::assertFalse(Auth::check());
    }
}
