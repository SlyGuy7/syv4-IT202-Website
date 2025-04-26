// Steven Vernikov | 4/24/25 | IT-202-002 | Phase 5 | syv4@njit.edu
function getRealTime() {
  // retrieve the DOM objects to place the content
  var domcategories     = document.getElementById("categoryID");
  var domproducts          = document.getElementById("productID");
  var domlistpricetotal = document.getElementById("listpricetotal");

  // send the GET request to realtime.php to retrieve the data using XMLHttpRequest
  var request = new XMLHttpRequest();
  request.open("GET", "realtime.php", true);

  request.onreadystatechange = function() {
      if (request.readyState === 4 && request.status === 200) {
          // parse the XML document
          var xmldoc = request.responseXML;

          var categoriesNode    = xmldoc.getElementsByTagName("categories")[0];
          var productsNode         = xmldoc.getElementsByTagName("products")[0];
          var priceTotalNode    = xmldoc.getElementsByTagName("listpricetotal")[0];

          domcategories.innerHTML     = categoriesNode.textContent;
          domproducts.innerHTML          = productsNode.textContent;
          domlistpricetotal.innerHTML = priceTotalNode.textContent;
      }
  };

  request.send();
}
