<?php
// results.php - Search Results
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoDaddy Clone - Results</title>
  <style>
    body { font-family: Arial; background: #f8f9fa; margin:0; }
    header { background:#111;color:#fff;padding:15px;text-align:center;font-size:22px; }
    .results { width:90%;max-width:900px;margin:30px auto;background:white;padding:20px;
               border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    .domain { display:flex;justify-content:space-between;align-items:center;
              padding:10px 0;border-bottom:1px solid #ddd; }
    button { padding:8px 14px;background:#28a745;color:#fff;border:none;border-radius:4px;cursor:pointer; }
    footer { background:#111;color:#fff;text-align:center;padding:10px;margin-top:30px; }
  </style>
</head>
<body>
  <header>Domain Search Results</header>
  <div class="results" id="resultsBox"></div>
  <footer>© 2025 GoDaddy Clone</footer>
 
  <script>
    let searchDomain = localStorage.getItem("searchDomain") || "example";
    let extensions = [".com", ".net", ".org", ".io"];
    let prices = {"com":9.99,"net":11.99,"org":10.99,"io":39.99};
    let resultsBox = document.getElementById("resultsBox");
 
    resultsBox.innerHTML = "<h2>Results for: "+searchDomain+"</h2>";
 
    extensions.forEach(ext=>{
      let available = Math.random() > 0.5;
      let domain = searchDomain+ext;
      let html = `
        <div class="domain">
          <span>${domain} - ${available ? "✅ Available" : "❌ Taken"} - $${prices[ext.slice(1)]}</span>
          ${available ? `<button onclick="addToCart('${domain}',${prices[ext.slice(1)]})">Add to Cart</button>`:""}
        </div>`;
      resultsBox.innerHTML += html;
    });
 
    function addToCart(domain, price){
      let cart = JSON.parse(localStorage.getItem("cart") || "[]");
      cart.push({domain:domain,price:price});
      localStorage.setItem("cart",JSON.stringify(cart));
      alert(domain+" added to cart!");
      window.location.href="dashboard.php";
    }
  </script>
</body>
</html>
