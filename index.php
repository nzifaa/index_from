<?php
// CLASS untuk menyimpan data person (OOP = nilai tambah!)
class Person {
    public string $firstname;
    public string $lastname;
    public string $phone;
    public string $address;

    public function __construct($firstname, $lastname, $phone, $address) {
        $this->firstname = htmlspecialchars($firstname);
        $this->lastname  = htmlspecialchars($lastname);
        $this->phone     = htmlspecialchars($phone);
        $this->address   = htmlspecialchars($address);
    }

    public function getFullName(): string {
        return $this->firstname . ' ' . $this->lastname;
    }
}

// Proses form kalau sudah di-submit
$person = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $person = new Person(
        $_POST['firstname'] ?? '',
        $_POST['lastname']  ?? '',
        $_POST['phone']     ?? '',
        $_POST['address']   ?? ''
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Form PHP</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 { margin-bottom: 20px; color: #1a3a5c; }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        textarea { height: 80px; resize: none; }
        button {
            background: #1a7abf;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            float: right;
        }
        button:hover { background: #155f99; }
        .result {
            margin-top: 20px;
            padding: 15px;
            border-top: 1px solid #eee;
            font-size: 14px;
            line-height: 1.8;
        }
        .reset-link {
            color: #1a7abf;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Input Form</h2>

    <form method="POST" action="">
        <input type="text" name="firstname"
               placeholder="Firstname"
               value="<?= $person ? $person->firstname : '' ?>">

        <input type="text" name="lastname"
               placeholder="Lastname"
               value="<?= $person ? $person->lastname : '' ?>">

        <input type="text" name="phone"
               placeholder="Phone Number"
               value="<?= $person ? $person->phone : '' ?>">

        <textarea name="address"
                  placeholder="Address"><?= $person ? $person->address : '' ?></textarea>

        <button type="submit">Submit</button>
        <div style="clear:both"></div>
    </form>

    <?php if ($person): ?>
    <div class="result">
        <p>Hi, my name is <strong><?= $person->getFullName() ?></strong></p>
        <p>Phone Number : <?= $person->phone ?></p>
        <p>Address : <?= $person->address ?></p>
        <br>
        <a href="index.php" class="reset-link">Reset</a>
    </div>
    <?php endif; ?>
</div>
</body>
</html>