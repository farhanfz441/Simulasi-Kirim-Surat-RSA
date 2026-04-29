<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aplikasi Enkripsi & Dekripsi XOR</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: sans-serif;
      background: #f0f0f0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
    }
    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.12);
      padding: 2rem;
      width: 100%;
      max-width: 480px;
    }
    h1 {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      color: #111;
    }
    label {
      display: block;
      font-size: 0.85rem;
      color: #444;
      margin-bottom: 5px;
    }
    input[type="text"], select {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 0.95rem;
      margin-bottom: 1rem;
      outline: none;
      transition: border 0.2s;
    }
    input[type="text"]:focus, select:focus {
      border-color: #4a90e2;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #4a90e2;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
    }
    button:hover { background: #2d6fc4; }
    .hasil-area {
      display: none;
      margin-top: 1.5rem;
      padding-top: 1.25rem;
      border-top: 1px solid #eee;
    }
    .hasil-label {
      font-size: 0.85rem;
      font-weight: 700;
      color: #444;
      margin-bottom: 6px;
    }
    .hasil-teks {
      font-size: 1.4rem;
      font-weight: 700;
      color: #111;
      word-break: break-all;
      margin-bottom: 1rem;
    }
    .detail-area {
      display: none;
      background: #f7f7f7;
      border-radius: 8px;
      padding: 0.9rem 1rem;
      font-size: 0.78rem;
      font-family: monospace;
      color: #555;
      max-height: 180px;
      overflow-y: auto;
      line-height: 1.9;
      margin-top: 0.5rem;
    }
    .detail-title {
      font-size: 0.78rem;
      font-weight: 700;
      color: #666;
      margin-bottom: 4px;
      font-family: monospace;
    }
    .error-area {
      display: none;
      margin-top: 1rem;
      padding: 0.75rem 1rem;
      background: #fff0f0;
      border: 1px solid #f5c6cb;
      border-radius: 6px;
      color: #c0392b;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>Aplikasi Enkripsi &amp; Dekripsi XOR</h1>

    <label for="inputPesan">Masukkan Pesan (Teks Asli / Cipher):</label>
    <input type="text" id="inputPesan" placeholder="Contoh: Rahasia Negara X" />

    <label for="inputKunci">Kata Kunci (Key):</label>
    <input type="text" id="inputKunci" placeholder="Contoh: UMPONTIANAK" />

    <label for="aksi">Pilih Aksi:</label>
    <select id="aksi">
      <option value="enkripsi">Enkripsi (Plain -&gt; Cipher)</option>
      <option value="dekripsi">Dekripsi (Cipher -&gt; Plain)</option>
    </select>

    <button onclick="proses()">Proses Kriptografi</button>

    <div class="error-area" id="errorArea">
      <span id="errorTeks"></span>
    </div>

    <div class="hasil-area" id="hasilArea">
      <div class="hasil-label">Hasil Proses:</div>
      <div class="hasil-teks" id="hasilTeks"></div>

      <div class="detail-title">Detail proses XOR (per karakter):</div>
      <div class="detail-area" id="detailArea"></div>
    </div>
  </div>

  <script>
    // XOR setiap karakter dengan kunci (cycling)
    function xorCipher(text, key) {
      let result = '';
      for (let i = 0; i < text.length; i++) {
        result += String.fromCharCode(
          text.charCodeAt(i) ^ key.charCodeAt(i % key.length)
        );
      }
      return result;
    }

    // String biasa → hex string
    function toHex(str) {
      return Array.from(str)
        .map(c => c.charCodeAt(0).toString(16).padStart(2, '0'))
        .join('');
    }

    // Hex string → string biasa
    function fromHex(hex) {
      let str = '';
      for (let i = 0; i < hex.length; i += 2) {
        str += String.fromCharCode(parseInt(hex.substr(i, 2), 16));
      }
      return str;
    }

    function proses() {
      const pesan  = document.getElementById('inputPesan').value;
      const kunci  = document.getElementById('inputKunci').value;
      const aksi   = document.getElementById('aksi').value;

      const hasilArea  = document.getElementById('hasilArea');
      const detailArea = document.getElementById('detailArea');
      const errorArea  = document.getElementById('errorArea');

      // Reset tampilan
      errorArea.style.display  = 'none';
      hasilArea.style.display  = 'none';
      detailArea.style.display = 'none';

      if (!pesan.trim()) {
        document.getElementById('errorTeks').textContent = 'Masukkan pesan terlebih dahulu.';
        errorArea.style.display = 'block';
        return;
      }
      if (!kunci.trim()) {
        document.getElementById('errorTeks').textContent = 'Masukkan kata kunci terlebih dahulu.';
        errorArea.style.display = 'block';
        return;
      }

      let hasil = '';
      let detailHTML = '';

      if (aksi === 'enkripsi') {
        // Plain text → XOR → hex
        const raw = xorCipher(pesan, kunci);
        hasil = toHex(raw);
        for (let i = 0; i < pesan.length; i++) {
          const p = pesan.charCodeAt(i);
          const k = kunci.charCodeAt(i % kunci.length);
          const r = p ^ k;
          detailHTML += `'${pesan[i]}' (0x${p.toString(16)}) XOR '${kunci[i % kunci.length]}' (0x${k.toString(16)}) = 0x${r.toString(16)}<br>`;
        }
      } else {
        // Validasi: harus hex string valid
        if (!/^[0-9a-fA-F]*$/.test(pesan) || pesan.length % 2 !== 0) {
          document.getElementById('errorTeks').textContent =
            'Format cipher tidak valid. Masukkan hex string hasil enkripsi (contoh: 072c382e...).';
          errorArea.style.display = 'block';
          return;
        }
        // Hex → raw bytes → XOR → plain text
        const raw = fromHex(pesan);
        hasil = xorCipher(raw, kunci);
        for (let i = 0; i < raw.length; i++) {
          const p = raw.charCodeAt(i);
          const k = kunci.charCodeAt(i % kunci.length);
          const r = p ^ k;
          detailHTML += `0x${p.toString(16)} XOR '${kunci[i % kunci.length]}' (0x${k.toString(16)}) = '${String.fromCharCode(r)}'<br>`;
        }
      }

      document.getElementById('hasilTeks').textContent = hasil;
      detailArea.innerHTML = detailHTML;
      hasilArea.style.display  = 'block';
      detailArea.style.display = 'block';
    }

    // Enter untuk proses
    document.getElementById('inputPesan').addEventListener('keydown', e => { if (e.key === 'Enter') proses(); });
    document.getElementById('inputKunci').addEventListener('keydown', e => { if (e.key === 'Enter') proses(); });
  </script>
</body>
</html>