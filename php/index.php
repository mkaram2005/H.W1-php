
<!DOCTYPE html>
<html>

<head>
    <title>PHP AES Encryption Assignment</title>
</head>
<body> 
    <h2>Encryption and decryption model</h2>
    <form method="POST">        
        <textarea name="text" rows="5" cols="50" placeholder="أدخل النص هنا"></textarea>
        <br><br>        
        <input type="submit" name="encrypt" value="encryption">
        <input type="submit" name="decrypt" value="Decrypt">
    </form>
</body>
</html>

<?php
if(isset($_POST['encrypt'])) {
    $plaintext = $_POST['text'];
    $key = 'mysecretkey12345mysecretkey12345';
    $iv = 'myiv123456789012'; 
        $encrypted = openssl_encrypt($plaintext, 'AES-256-CBC', $key, 0, $iv);

    echo "<h3>Ciphertext:</h3>";
    echo "<p>$encrypted</p>";
}

if(isset($_POST['decrypt'])) {
    $encrypted_text = $_POST['text'];
    $key = 'mysecretkey12345mysecretkey12345';
    $iv = 'myiv123456789012'; 
    $decrypted = openssl_decrypt($encrypted_text, 'AES-256-CBC', $key, 0, $iv);

    echo "<h3>Text after decryption</h3>";
    echo "<p>$decrypted</p>";
}
?>
