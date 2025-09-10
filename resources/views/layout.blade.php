<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", 'Custom Auth Laravel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" >
    <style>
      body {
          background-image: url('{{ asset('background.jpg') }}');
          background-size: cover;
          background-position: center;
          background-repeat: no-repeat;
          background-attachment: fixed;
      }

      .content-box {
          background-color: rgba(255, 255, 255, 0.9);
          margin: 100px auto;
          padding: 40px;
          max-width: 600px;
          border-radius: 10px;
          box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      }

      /* Blurred Sidebar Styling */
      .bg-dark.text-white.p-3 {
          background: rgba(0, 0, 0, 0.3) !important;
          backdrop-filter: blur(10px);
          -webkit-backdrop-filter: blur(10px);
          border-right: 1px solid rgba(255, 255, 255, 0.1);
          box-shadow: 2px 0 20px rgba(0, 0, 0, 0.2);
      }

      /* Navigation Links Styling */
      .bg-dark .nav-link {
          background: rgba(255, 255, 255, 0.1);
          border-radius: 8px;
          margin-bottom: 8px;
          transition: all 0.3s ease;
          backdrop-filter: blur(5px);
      }

      .bg-dark .nav-link:hover {
          background: rgba(255, 255, 255, 0.2);
          transform: translateX(5px);
      }

      /* Logout Button Styling */
      .bg-dark .btn-danger {
          background: rgba(220, 53, 69, 0.8);
          border: 1px solid rgba(220, 53, 69, 0.5);
          backdrop-filter: blur(5px);
          transition: all 0.3s ease;
      }

      .bg-dark .btn-danger:hover {
          background: rgba(220, 53, 69, 1);
          transform: translateY(-2px);
          box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
      }

      /* Dashboard Title Styling */
      .bg-dark h4 {
          background: rgba(255, 255, 255, 0.1);
          padding: 15px;
          border-radius: 8px;
          margin-bottom: 20px;
          backdrop-filter: blur(5px);
          border: 1px solid rgba(255, 255, 255, 0.1);
          text-align: center;
      }

      /* Additional styling for better visibility */
      .bg-dark .nav-link i {
          margin-right: 8px;
          opacity: 0.8;
      }

      /* Make the main content area also slightly transparent */
      .col-md-9 .content-box {
          background: rgba(245, 240, 240, 0.85) !important;
          backdrop-filter: blur(5px);
          -webkit-backdrop-filter: blur(5px);
      }

      /* Responsive adjustments */
      @media (max-width: 768px) {
          .bg-dark.text-white.p-3 {
              background: rgba(0, 0, 0, 0.5) !important;
              backdrop-filter: blur(8px);
          }
      }
    </style>
</head>
<body>

@yield('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" ></script>

</body>
</html>