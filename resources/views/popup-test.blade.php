<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Popup Test</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Floating button styling */
    .floating-button {
      position: fixed;
      bottom: 25px;
      right: 25px;
      z-index: 9999;
    }

    .floating-button button {
      background-color: #e63946;
      color: white;
      border: none;
      padding: 14px 22px;
      border-radius: 50px;
      font-size: 16px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      transition: all 0.3s ease;
    }

    .floating-button button:hover {
      background-color: #d62828;
    }

    /* Popup overlay */
    .popup-overlay {
      display: none;
      position: fixed;
      z-index: 10000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }

    /* Popup box */
    .popup-box {
      background: white;
      width: 90%;
      max-width: 600px;
      padding: 20px;
      border-radius: 12px;
      position: relative;
      box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }

    /* Close button */
    .close-popup {
      position: absolute;
      top: 8px;
      right: 14px;
      font-size: 28px;
      color: #333;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <!--<h2>Laravel Floating Button Test Page</h2>-->

  <!-- Floating Button -->
  <div id="floating-button" class="floating-button">
    <button id="open-popup">Apply Now</button>
  </div>

  <!-- Popup Form -->
  <div id="popup-overlay" class="popup-overlay">
    <div class="popup-box">
      <span class="close-popup" id="close-popup">&times;</span>
      <iframe
        src="https://new.imtsinstitute.com/Admission/?source=10&UTM_source=ED&title=ED&"
        width="100%"
        height="520px"
        style="border:none;"
      ></iframe>
    </div>
  </div>

  <script>
    document.getElementById('open-popup').addEventListener('click', function() {
      document.getElementById('popup-overlay').style.display = 'flex';
    });

    document.getElementById('close-popup').addEventListener('click', function() {
      document.getElementById('popup-overlay').style.display = 'none';
    });

    document.getElementById('popup-overlay').addEventListener('click', function(e) {
      if (e.target.id === 'popup-overlay') {
        document.getElementById('popup-overlay').style.display = 'none';
      }
    });
  </script>

</body>
</html>
