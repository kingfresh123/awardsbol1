<?php
$conn = new mysqli("localhost","root","","music_awards");
if($conn->connect_error){ die("Database error"); }

// VERIFY PAYMENT
if(isset($_GET['verify'])){
    $reference = $_GET['reference'];
    $nominee = intval($_GET['nominee']);
    $votes = intval($_GET['votes']);
    $email = $_GET['email'];

    $curl = curl_init();
    curl_setopt_array($curl, [
      CURLOPT_URL => "https://api.paystack.co/transaction/verify/".$reference,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_HTTPHEADER => [
        "Authorization: sk_live_ed0d5dc014b4f65ee39cebcf993d00b5eb1e1dfd"
      ],
    ]);
    $response = curl_exec($curl);
    curl_close($curl);
    $result = json_decode($response);

    if($result->data->status=="success"){
        $check = $conn->query("SELECT * FROM votes WHERE reference='$reference'");
        if($check->num_rows==0){
            $conn->query("INSERT INTO votes (nominee_id,email,votes,reference) VALUES ('$nominee','$email','$votes','$reference')");
            $conn->query("UPDATE nominees SET votes = votes + $votes WHERE id=$nominee");
            echo "<script>alert('✅ Payment Successful! Votes Counted.');</script>";
        } else {
            echo "<script>alert('⚠ Reference Already Used');</script>";
        }
    } else {
        echo "<script>alert('❌ Payment Failed');</script>";
    }
}

// FETCH NOMINEES
$nominees = $conn->query("SELECT * FROM nominees");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ghana Music Awards 2026</title>
<script src="https://js.paystack.co/v1/inline.js"></script>
<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#111;color:white;}
header{text-align:center;padding:20px;font-size:24px;background:linear-gradient(90deg,gold,orange);color:black;}
.container{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;padding:20px;}
.card{backdrop-filter: blur(15px);background:rgba(255,255,255,0.05);border-radius:20px;padding:15px;box-shadow:0 0 25px rgba(255,215,0,0.2);transition:0.3s;}
.card:hover{transform:scale(1.03);}
.card img{width:100%;height:220px;object-fit:cover;border-radius:15px;}
h3{margin:10px 0 5px;}
p{color:gold;font-size:14px;}
input{width:100%;padding:10px;border:none;border-radius:10px;margin-top:8px;}
button{width:100%;padding:12px;border:none;border-radius:12px;margin-top:10px;background:linear-gradient(90deg,gold,orange);font-weight:bold;cursor:pointer;}
button:hover{opacity:0.9;}
.admin{padding:20px;margin-top:40px;background:#000;}
table{width:100%;border-collapse:collapse;margin-top:10px;}
th,td{padding:10px;text-align:center;border-bottom:1px solid gold;}
.footer{text-align:center;padding:20px;font-size:12px;color:gray;}
@media(max-width:600px){header{font-size:18px;}}
</style>
</head>
<body>

<header>🏆 GHANA MUSIC AWARDS 2026</header>

<div class="container">
<?php while($row=$nominees->fetch_assoc()){ ?>
<div class="card">
<img src="<?php echo $row['image']; ?>">
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['category']; ?></p>
<input type="email" id="email<?php echo $row['id']; ?>" placeholder="Your Email">
<input type="number" id="votes<?php echo $row['id']; ?>" placeholder="Number of Votes (1 GHS each)" min="1">
<button onclick="payWithPaystack(<?php echo $row['id']; ?>)">Vote Now</button>
</div>
<?php } ?>
</div>

<script>
function payWithPaystack(nomineeId){
    let email=document.getElementById("email"+nomineeId).value;
    let votes=document.getElementById("votes"+nomineeId).value;
    if(!email || votes<1){alert("Enter valid details");return;}
    let amount=votes*100;
    var handler=PaystackPop.setup({
        key:'pk_live_19c23d4809beb2c272365eb1d0d22d3e8cd7fd9f',
        email:email,
        amount:amount,
        currency:'GHS',
        callback:function(response){
            window.location="?verify=1&reference="+response.reference+"&nominee="+nomineeId+"&votes="+votes+"&email="+email;
        },
        onClose:function(){alert('Transaction cancelled');}
    });
    handler.openIframe();
}
</script>

<div class="admin">
<h2>📊 ADMIN DASHBOARD</h2>
<table>
<tr><th>Nominee</th><th>Category</th><th>Total Votes</th></tr>
<?php
$result = $conn->query("SELECT * FROM nominees ORDER BY votes DESC");
while($row=$result->fetch_assoc()){
    echo "<tr><td>{$row['name']}</td><td>{$row['category']}</td><td>{$row['votes']}</td></tr>";
}
?>
</table>
</div>

<div class="footer">© 2026 Ghana Music Awards | 1 Vote = 1 GHS</div>

</body>
</html>