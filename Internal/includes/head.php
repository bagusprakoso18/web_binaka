<?php $pageTitle = $pageTitle ?? 'Portal Operasional Stamet Binaka'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?> — Portal Operasional Stamet Binaka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
          colors: {
            bmkg: {
              blue: '#005596',
              blueDark: '#003D6E',
              blueLight: '#E6F0F8',
              green: '#009B4C',
              greenLight: '#E6F5ED',
              canvas: '#F1F5F9',
              slate: '#0F2537',
            }
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #F1F5F9; }
    .tab-btn.active {
      background-color: #0066B2;
      color: #FFFFFF;
      box-shadow: 0 4px 12px -2px rgba(0, 102, 178, 0.35);
    }
    .nav-item.active {
      background-color: #E6F0F8;
      color: #005596;
    }
  </style>
</head>
<body class="min-h-screen flex text-slate-800">