<?php
// index.php - Homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoDaddy Clone - Home</title>
  <style>
    body {
      margin: 0; font-family: Arial, sans-serif;
      background: #f8f9fa; color: #333;
    }
    header {
      background: #111; color: #fff; padding: 15px;
      text-align: center; font-size: 24px; font-weight: bold;
    }
    .search-bar {
      display: flex; justify-content: center; margin: 40px auto;
    }
    .search-bar input {
      padding: 12px; width: 400px; border: 2px solid #111;
      border-radius: 4px 0 0 4px; font-size: 16px;
    }
    .search-bar button {
      padding: 12px 20px; background: #28a745; color: white;
      border: none; border-radius: 0 4px 4px 0; cursor: pointer;
      font-size: 16px; font-weight: bold;
    }
    .promos, .pricing {
      width: 90%; max-width: 1000px; margin: 20px auto;
      background: white; padding: 20px; border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .promos h2, .pricing h2 { margin-top: 0; }
    .pricing table {
      width: 100%; border-collapse: collapse; margin-top: 10px;
    }
    .pricing th, .pricing td {
      border: 1px solid #ddd; padding: 12px; text-align: center;
    }
    footer {
      background: #111; color: #fff; text-align: center;
      padding: 10px; margin-top: 40px;
    }
  </style>
</head>
<body>
  <header>GoDaddy Clone</header>
 
  <div class="search-bar">
    <input type="text" id="domainInput" placeholder="Find your perfect domain...">
    <button onclick="searchDomain()">Search</button>
  </div>
 
  <div class="promos">
    <h2>🔥 Promotions</h2>
    <p>Get your first .com domain for just <b>$0.99</b> for the first year!</p>
    <p>Special discount on .org and .net domains this week!</p>
  </div>
 
  <div class="pricing">
    <h2>💰 Domain Pricing</h2>
    <table>
      <tr><th>Extension</th><th>Price (per year)</th></tr>
      <tr><td>.com</td><td>$9.99</td></tr>
      <tr><td>.net</td><td>$11.99</td></tr>
      <tr><td>.org</td><td>$10.99</td></tr>
      <tr><td>.io</td><td>$39.99</td></tr>
    </table>
  </div>
 
  <footer>© 2025 GoDaddy Clone | Made with ❤️</footer>
 
  <script>
    function searchDomain() {
      let domain = document.getElementById("domainInput").value.trim();
      if(domain) {
        localStorage.setItem("searchDomain", domain);
        window.location.href = "results.php";
      } else {
        alert("Please enter a domain name to search.");
      }
    }
  </script>
</body>
</html>
