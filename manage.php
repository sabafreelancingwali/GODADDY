<?php
// manage.php - Domain Management
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GoDaddy Clone - Manage Domains</title>
  <style>
    body { font-family: Arial;background:#f8f9fa;margin:0; }
    header { background:#111;color:#fff;padding:15px;text-align:center;font-size:22px; }
    .domains { width:90%;max-width:900px;margin:30px auto;background:white;padding:20px;
               border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    table { width:100%;border-collapse:collapse; }
    th,td { border:1px solid #ddd;padding:10px;text-align:center; }
    button { padding:6px 12px;background:#28a745;color:#fff;border:none;border-radius:4px;cursor:pointer; }
    footer { background:#111;color:#fff;text-align:center;padding:10px;margin-top:30px; }
  </style>
</head>
<body>
  <header>Manage Your Domains</header>
  <div class="domains">
    <h2>🌐 Registered Domains</h2>
    <table id="domainTable">
      <tr><th>Domain</th><th>Expiry Date</th><th>Actions</th></tr>
    </table>
  </div>
  <footer>© 2025 GoDaddy Clone</footer>
 
  <script>
    let myDomains = JSON.parse(localStorage.getItem("myDomains") || "[]");
    let table = document.getElementById("domainTable");
 
    if(myDomains.length === 0){
      table.innerHTML += "<tr><td colspan='3'>No domains registered yet.</td></tr>";
    } else {
      myDomains.forEach((d,idx)=>{
        table.innerHTML += `
          <tr>
            <td>${d.domain}</td>
            <td>${d.expiry}</td>
            <td>
              <button onclick="renew(${idx})">Renew</button>
              <button onclick="transfer(${idx})">Transfer</button>
              <button onclick="removeDomain(${idx})">Remove</button>
            </td>
          </tr>`;
      });
    }
 
    function renew(index){
      let expiry = new Date();
      expiry.setFullYear(expiry.getFullYear()+1);
      myDomains[index].expiry = expiry.toDateString();
      localStorage.setItem("myDomains",JSON.stringify(myDomains));
      alert("Domain renewed!");
      location.reload();
    }
    function transfer(index){
      alert("Domain transfer process (mock).");
    }
    function removeDomain(index){
      if(confirm("Remove domain?")){
        myDomains.splice(index,1);
        localStorage.setItem("myDomains",JSON.stringify(myDomains));
        location.reload();
      }
    }
  </script>
</body>
</html>
