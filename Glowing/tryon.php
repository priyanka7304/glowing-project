<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Try-On Modal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Full-screen height modal */
        .modal-dialog {
            max-width: 450px; /* Adjust width */
            height: 100vh; /* Full screen height */
            margin: auto;
            display: flex;
            align-items: center;
        }

        .modal-content {
            height: 100vh;
            background-color: #dabea5; /* Adjust color */
            border: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
        }

        /* Modal Header (Logo) */
        .modal-header {
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 10px;
        }

        .modal-header img {
            max-width: 80%; /* Adjust logo size */
        }

        /* Close button */
        .btn-close {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            color: black;
            opacity: 1;
        }

        /* Centered content */
        .modal-body {
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-end; /* Move content to the bottom */
            align-items: center;
            width: 100%;
            padding: 30px;
        }

        /* Title */
        h3 {
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        /* Buttons */
        .btn-custom {
            width: 90%;
            padding: 12px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .btn-black {
            background: black;
            color: white;
            border: none;
        }

        .btn-white {
            background: white;
            border: 2px solid black;
        }
    </style>
</head>
<body>

<!-- Button to Open the Modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#virtualTryOnModal">
    Open Try-On Modal
</button>

<!-- Modal -->
<div class="modal fade" id="virtualTryOnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            
            <!-- Modal Header (Logo) -->
            <div class="modal-header">
                <img src="logo.png" alt="Glowing">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <h3>VIRTUAL TRY-ON</h3>
                <p>For the best Virtual Try-On experience, please use Safari on iOS and Chrome on Android.</p>
                
                <button class="btn btn-custom btn-black">Selfie mode</button>
                <button class="btn btn-custom btn-white">Upload photo</button>
                <button class="btn btn-custom btn-white">Use model</button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
