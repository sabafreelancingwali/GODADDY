<?php
// dashboard.php - Cart Overview
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoDaddy Clone - Dashboard</title>
  <style>
    body { font-family: Arial;background:#f8f9fa;margin:0; }
    header { background:#111;color:#fff;padding:15px;text-align:center;font-size:22px; }
    .cart { width:90%;max-width:900px;margin:30px auto;background:white;padding:20px;
            border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    table { width:100%;border-collapse:collapse; }
    th,td { border:1px solid #ddd;padding:10px;text-align:center; }
    button { padding:10px 18px;background:#007bff;color:#fff;border:none;border-radius:4px;cursor:pointer;margin-top:15px; }
    footer { background:#111;color:#fff;text-align:center;padding:10px;margin-top:30px; }
  </style>
</head>
<body>
  <header>Your Dashboard - Cart</header>
  <div class="cart">
    <h2>🛒 Your Cart</h2>
    <table id="cartTable">
      <tr><th>Domain</th><th>Price</th></tr>
    </table>
    <button onclick="checkout()">Proceed to Checkout</button>
  </div>
  <footer>© 2025 GoDaddy Clone</footer>
 
  <script>
    let cart = JSON.parse(localStorage.getItem("cart") || "[]");
    let table = document.getElementById("cartTable");
    let total = 0;
    cart.forEach(item=>{
      table.innerHTML += `<tr><td>${item.domain}</td><td>$${item.price}</td></tr>`;
      total += item.price;
    });
    table.innerHTML += `<tr><td><b>Total</b></td><td><b>$${total}</b></td></tr>`;
 
    function checkout(){
      let myDomains = JSON.parse(localStorage.getItem("myDomains") || "[]");
      let expiry = new Date();
      expiry.setFullYear(expiry.getFullYear()+1);
      cart.forEach(item=>{
        myDomains.push({domain:item.domain,expiry:expiry.toDateString()});
      });
      localStorage.setItem("myDomains",JSON.stringify(myDomains));
      localStorage.removeItem("cart");
      alert("Checkout successful! Your domains are registered.");
      window.location.href="manage.php";
    }
  </script>
</body>
</html>
