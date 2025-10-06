<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cat Artworks - Art Institute of Chicago</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #333;
    }
    .artwork {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      margin: 20px auto;
      padding: 20px;
      max-width: 700px;
    }
    img {
      width: 100%;
      border-radius: 10px;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <h1>🐱 Cat Artworks from the Art Institute of Chicago</h1>

  <?php
  // Step 1: API URL
  $url = "https://api.artic.edu/api/v1/artworks/search?q=cats";

  // Step 2: Get JSON data from the API
  $json = file_get_contents($url);

  // Step 3: Decode JSON into PHP array
  $data = json_decode($json, true);

  // Step 4: Access artworks data
  if (isset($data['data'])) {
      $artworks = $data['data'];

      // Step 5: Loop through each artwork
      foreach ($artworks as $art) {
          $title = $art['title'] ?? 'Untitled';
          $artist = $art['artist_title'] ?? 'Unknown Artist';
          $date = $art['date_display'] ?? 'Unknown Date';
          $image_id = $art['image_id'] ?? null;

          echo "<div class='artwork'>";
          echo "<h2>$title</h2>";
          echo "<p><strong>Artist:</strong> $artist</p>";
          echo "<p><strong>Date:</strong> $date</p>";

          if ($image_id) {
              $image_url = "https://www.artic.edu/iiif/2/$image_id/full/843,/0/default.jpg";
              echo "<img src='$image_url' alt='$title'>";
          }

          echo "</div>";
      }
  } else {
      echo "<p>No artworks found.</p>";
  }
  ?>

</body>
</html>
