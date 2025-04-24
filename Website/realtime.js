// Steven Vernikov | 4/24/25 | IT-202-002 | Phase 5 | syv4@njit.edu
function getRealTime() {
    console.log("getRealTime() running…");
  
    // Retrieve the DOM elements to place the content
    var domcategories = document.getElementById("categorycount");
    var domitems = document.getElementById("itemcount");
    var domlistpricetotal = document.getElementById("listpricetotal");
    var domwholesaletotal = document.getElementById("wholesaletotal");
  
    // Create a new XMLHttpRequest to send the GET request to realtime.php
    var request = new XMLHttpRequest();
    request.open("GET", "realtime.php", true);
  
    // Define what happens when the request state changes
    request.onreadystatechange = function () {
      // Check if the request is complete and successful
      if (request.readyState == 4 && request.status == 200) {
        // Parse the XML response
        var xmldoc = request.responseXML;
  
        // Safely get elements and check if they exist before accessing childNodes
        var categories = xmldoc.getElementsByTagName("categories")[0] ? xmldoc.getElementsByTagName("categories")[0].childNodes[0].nodeValue : "N/A";
        var items = xmldoc.getElementsByTagName("items")[0] ? xmldoc.getElementsByTagName("items")[0].childNodes[0].nodeValue : "N/A";
        var listpricetotal = xmldoc.getElementsByTagName("listpricetotal")[0] ? xmldoc.getElementsByTagName("listpricetotal")[0].childNodes[0].nodeValue : "N/A";
        var wholesaletotal = xmldoc.getElementsByTagName("wholesaletotal")[0] ? xmldoc.getElementsByTagName("wholesaletotal")[0].childNodes[0].nodeValue : "N/A";
  
        // Log values to make sure everything is parsed
        console.log("Categories:", categories);
        console.log("Items:", items);
        console.log("List Price Total:", listpricetotal);
        console.log("Wholesale Price Total:", wholesaletotal);
  
        // Update the HTML elements with the fetched data
        domcategories.innerHTML = categories;
        domitems.innerHTML = items;
        domlistpricetotal.innerHTML = listpricetotal;
        domwholesaletotal.innerHTML = wholesaletotal;
      }
    };
  
    // Send the GET request to the server
    request.send();
  }
  