<!DOCTYPE html>
<html>
<head>
    <title>Vigenere Cipher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .nav {
            text-align: center;
            margin-bottom: 20px;
        }

        .nav a {
            text-decoration: none;
            margin: 0 10px;
            color: #555;
            font-weight: bold;
        }

        .nav a.active {
            color: #667eea;
        }

        label {
            font-weight: 600;
        }

        textarea, input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        textarea {
            resize: none;
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #667eea;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5a67d8;
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background: #f1f3f5;
            border-radius: 8px;
        }

        .copy-btn {
            margin-top: 10px;
            background: #28a745;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>

</head>
<body>

<div class="container">

    <h2><?= ($mode == 'encrypt') ? '🔐 Encrypt' : '🔓 Decrypt' ?></h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalKelompok">
        👥 Nama Kelompok
    </button>

    <div class="nav">
        <a href="/Vigenere/public/encrypt" class="<?= ($mode=='encrypt')?'active':'' ?>">Encrypt</a>
        |
        <a href="/Vigenere/public/decrypt" class="<?= ($mode=='decrypt')?'active':'' ?>">Decrypt</a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= ($mode == 'encrypt') ? '/Vigenere/public/encrypt-process' : '/Vigenere/public/decrypt-process' ?>">

        <label><?= ($mode == 'encrypt') ? 'Plain Text' : 'Cipher Text' ?></label>
        <textarea name="text"><?= $text ?></textarea>

        <label>Key</label>
        <input type="text" name="key" value="<?= $key ?>">

        <button type="submit">
            <?= ($mode == 'encrypt') ? 'Encrypt' : 'Decrypt' ?>
        </button>
    </form>

    <?php if ($result): ?>
        <div class="result">
            <strong>Hasil:</strong><br>
            <span id="resultText"><?= $result ?></span>

            <button class="copy-btn" onclick="copyText()">Copy</button>
        </div>
    <?php endif; ?>

</div>
<div class="modal fade" id="modalKelompok" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Nama Kelompok</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>
            1. Nabila Zahro (232350001)<br>
            2. Muhammad Habibie (232350009)<br>
            3. Naufal Al Munawar (232350019)
        </p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Tutup
        </button>
      </div>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function copyText() {
    let text = document.getElementById("resultText").innerText;
    navigator.clipboard.writeText(text);
    alert("Hasil disalin!");
}
</script>

</body>
</html>