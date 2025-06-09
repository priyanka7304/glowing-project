<?php
include 'header.php';
include 'conn.php';
$query = "SELECT * FROM models_tbl where model_type='makeup'";
$data = mysqli_query($conn, $query);


$targetDir = "C:/wamp64/www/Glowing/image/tryon/";  // Correct directory
$targetFile = $targetDir . "input_image.jpg";

// Ensure directory exists
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true); // Create folder with full permissions
}

$product_id = isset($_SESSION['product_selected']) ? $_SESSION['product_selected']: 0;
$user_id = isset($_SESSION['user_id']) ?$_SESSION['user_id']: null;
$wishlist_class = "far"; // Default empty heart

if ($user_id) {
    $check_query = "SELECT * FROM wishlist_tbl WHERE pid = $product_id AND cid = $user_id";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        $wishlist_class = "fas"; // Filled heart if in wishlist
    }
}
?>
  
    <style>
    
    .modal-dialog {
        max-width: 450px;
        height: 100vh;
        margin: auto;
        display: flex;
        align-items: center;
    }

    .modal-content {
        height: 100vh;
        background-color: #dabea5;
        border: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        /* align-items: center;  */
        padding: 20px;
    }
    .try-on-modal-content{
        height: 100vh;
        background-color: #dabea5;
        border: none;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
    }
   
    .modal-header {
        width: 100%;
        display: flex;
        justify-content: center;
        padding: 10px;
    }

    .modal-header img {
        max-width: 80%;
    } 

    /* Close button */
    /* .btn-close {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 1.5rem;
        color: black;
        opacity: 1;
    } */
    .back-btn:focus, 
    .back-btn:active {
        outline: none !important;
        box-shadow: none !important;
    }

    /* Centered content */
    .modal-body {
        text-align: center;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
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

    .back-btn {
        border: none;
        background: none;
        font-size: 24px;
        position: absolute;
        left: 15px;
        top: 15px;
        color: #333;
        cursor: pointer;
    }

    .back-btn span {
        font-weight: bold;
        font-size: 28px;
        margin-top: -8px;
    }

    .back-btn:hover span {
        color: #000;
    }

    /* Instruction Sections */
    .instruction-section {
        width: 100%;
        display: flex;
        align-items: center;
        padding: 10px;
        border-bottom: 2px solid black;
        margin-bottom: 10px;
    }

    .instruction-section img {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        margin-right: 10px;
    }

    .instruction-text {
        font-size: 16px;
        font-weight: 500;
        text-align: left;
    }

    /* Category Section Styling */
    #categoryProductContainer {
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    /* Ensure both selected category and product section are aligned horizontally */
    #categoryProductContainer {
    display: flex;
    flex-direction: column;
    width: 100%;
}

.row {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

#categorySection {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin-top: 20px;
}

#categorySection .option-item {
    cursor: pointer;
    transition: opacity 0.3s ease;
}

#productSection {
    display: flex;
    flex-direction: row;
    overflow-x: auto;
    margin-top: 20px;
}
.back-button {
    color: #000;
    border: none; /* Remove border */
    padding: 5px 10px; /* Reduce padding to make it smaller */
    font-size: 25px; /* Keep font size */
    cursor: pointer; /* Add pointer cursor */
    display: flex; /* Ensures it aligns properly */
    width: 40px; /* Set a fixed width */
    height: 40px; /* Set a fixed height */
    line-height: normal; /* Prevents extra spacing */
    border: none;
}
.back-button:focus {
    outline: none; /* Remove default outline */
}
/* Initially hide the back button */
#backToCategories {
    display: none;
}
#selectedcategory {
    display: none; /* Keep it hidden until a category is selected */
}
/* #compare_image {
    display: none; Ensure it's hidden initially
} */

.color-circle {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin: 5px;
    cursor: pointer;
    display: inline-block;
    border: 2px solid #ccc;
}
.color-circle:hover {
    border: 2px solid black;
}
    .row-wrapper {
        width: 100%;
        max-height: 500px; /* Adjust based on image size */
        overflow-y: auto; /* Enables vertical scrolling */
        border: 1px solid #ccc; /* Optional: Just to visualize the container */
    }

    .row-container {
        display: flex;
        flex-wrap: wrap; /* Allows multiple rows */
    }

    .column-box {
        width: 50%; /* Ensures 2 images per row */
        padding: 5px;
    }

    .column-box img {
        width: 100%; /* Ensures images take full width */
        display: block;
    }
    #cross {
    position: absolute;
    top: 10px;
    right: 10px;
}

.file-upload {
    width: 100%;
    font-family: sans-serif;
  }
  .file-upload-label {
    margin-bottom: 8px;
  }
  .badge {
    display: inline-block;
    padding: 2px 10px;
    font-size: 12px;
    font-weight: 500;
    background-color: rgba(0,0,0,0.05);
    color: rgba(0,0,0,0.8);
    border-radius: 9999px;
  }
  .file-upload-container {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    overflow: hidden;
    transition: all 0.3s;
  }
  .file-upload-container:hover {
    border-color: #d1d5db;
  }
  .file-name {
    flex: 1;
    padding: 10px 12px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .file-icon {
    width: 20px;
    height: 20px;
    background-color: #6b7280;
    mask: url('file-icon.svg') no-repeat center;
    -webkit-mask: url('file-icon.svg') no-repeat center;
  }
  .file-name span {
    font-size: 14px;
    color: #6b7280;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .upload-button {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    height: 100%;
    background-color: #000;
    color: white;
    font-size: 14px;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: background-color 0.2s;
  }
  .upload-button:hover {
    background-color: rgba(0,0,0,0.9);
  }
  .upload-button:active {
    background-color: rgba(0,0,0,0.8);
  }
  .upload-icon {
    width: 16px;
    height: 16px;
    background-color: white;
    mask: url('upload-icon.svg') no-repeat center;
    -webkit-mask: url('upload-icon.svg') no-repeat center;
  }

  </style>
    <section class="section-special bg-fixed section offer"
        style="background-image: url(./assets/img/try5.jpg); margin-right:1%;margin-left:1%;">
        <br><br><br><br><br><br>
        <br><br><br><br><br><br>
        <br><br><br><br><br>
        </div>

        </div>
    </section>


    <br><br>
    <div class="row">
        <div class="col-sm-6">
            <p style="font-size:20px;margin-left:25%">Glowing SKIN PRO</p><br>
            <p style="font-size:16px;margin-left:25%">Know your skin better with Glowing Skin Pro. An intelligent AI-based
                platform built with data from over 30 million faces,
                analyses your skin and tells you which products you need and why you need them. Truly your skin's BFF.
            </p>

            <div class="product__load--more" style="margin-left:25%;">
                <a class="load__more--btn primary__btn" style="text-align:center;width: 50%;" data-bs-toggle="modal"
                    data-bs-target="#virtualTryOnModal" href="#">TRY NOW</a>
            </div>
            <br><br>
            <p style="font-size:20px;margin-left:25%">How does the Glowing<br>Skin Pro work?</p>
            <br><br><br>

            <div class="row">
                <div class="col-sm-5">
                    <img src="./assets/img/camera.png" style="width:20%;margin-left:55%">
                </div>
                <div class="col-sm-6">
                    <p style="font-size:16px;margin-left:-15%">Just click or upload a selfie and the Glowing Skin Pro will
                        use advance technology to analyse your skin. Don't worry it won't take long.</p>
                </div>
            </div>
            <hr style="margin-left:20%">
            <br>
            <div class="row">
                <div class="col-sm-5">
                    <img src="./assets/img/bulb.png" style="width:20%;margin-left:55%">
                </div>
                <div class="col-sm-6">
                    <p style="font-size:16px;margin-left:-15%">Basis your skin analysis, we will recommend a tailored
                        skincare routine unique to your needs. Are you ready for the skin of your dreams?</p>
                </div>
            </div>
        </div>

        <div class="col-sm-6">
            <img src="./assets/img/index-11.jpg" style="margin-left:10%;width:68%">
        </div>

    </div>

    <div class="modal fade" id="virtualTryOnModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header (Logo) -->
                <div class="modal-header">
                    <img src="assets/img/logo.png" alt="Glowing">
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> -->
                    <a href="makeup_tryon.php" id="cross" style="cursor: pointer; text-decoration: none;   ">
    <img src="assets/img/cross.png" alt="cross" style="width: 30px; height: 30px;">
</a>

                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <h3>VIRTUAL TRY-ON</h3>
                    <p>For the best Virtual Try-On experience, please use Safari on iOS and Chrome on Android.</p>

                    <!-- <button class="btn btn-custom btn-black">Selfie mode</button> -->
                    <button class="btn btn-custom btn-white" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">Upload Photo</button>
                    <button class="btn btn-custom btn-white" data-bs-toggle="modal" data-bs-target="#useModelModal">Use Model</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="useModelModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content" style="background: white;">
                <div class="modal-header">

                    <button type="button" class="btn back-btn" data-bs-toggle="modal" data-bs-target="#virtualTryOnModal">
                        <span>&lt;</span>
                    </button>
                    <img src="assets/img/logo.png" alt="Glowing" height="150px" width="150px">

                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> -->
                    <a href="makeup_tryon.php" id="cross" style="cursor: pointer; text-decoration: none;">
    <img src="assets/img/cross.png" alt="cross" style="width: 30px; height: 30px;">
</a>

                </div>
                <div class="modal-body" style="display: block;" id="model_modal">
                    <form method="post"  enctype="multipart/form-data">
                    <h3>Select Model</h3>
                    <p>Using a model is perfect when you don't want to Try the Products On Yourself.</p>
                    <div class="row-wrapper">
    <div class="row-container">
        <?php while ($model = mysqli_fetch_array($data)) { ?>
            <div class="column-box">
                <?php 
                $image = 'http://127.0.0.1:8000/storage/'.$model['model_image']; 
                ?>
                <img class="model-image" src="<?php echo $image; ?>" alt="Model Image" onClick="selectModel('<?php echo $image; ?>');">
            </div>
        <?php } ?>
    </div>
</div>
                    </form> 
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="uploadPhotoModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content" style="background: white;">
                <div class="modal-header">
                <button type="button" class="btn back-btn" onclick="switchModal('uploadPhotoModal', 'virtualTryOnModal')">
                    <span>&lt;</span>
                </button>

<script>
function switchModal(currentModalId, nextModalId) {

    var currentModal = document.getElementById(currentModalId);
    var nextModal = new bootstrap.Modal(document.getElementById(nextModalId));

    var bsModal = bootstrap.Modal.getInstance(currentModal);
    if (bsModal) {
        bsModal.hide();
    }

    currentModal.addEventListener('hidden.bs.modal', function () {
        nextModal.show();
    }, { once: true }); // Ensure the event is only triggered once
}
</script>

                    <img src="assets/img/logo.png" alt="Glowing" height="150px" width="150px">
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> -->
                    <a href="makeup_tryon.php" id="cross" style="cursor: pointer; text-decoration: none;">
    <img src="assets/img/cross.png" alt="cross" style="width: 30px; height: 30px;">
</a>

                </div>
                <div class="modal-body">
                <form method="post"  enctype="multipart/form-data">

                    <h3>Photo Instruction</h3>

                    <p>Upload a photo on which you want to perform virtual try on but make sure to follow the instructions
                        given below.</p>
                    <div class="row pb-2 pt-4" style="border-bottom: 2px solid rgb(0, 0, 0);">
                        <div class="col-4 pb-2"><img src="assets\img\step1.png" alt="instruction 1">
                        </div>
                        <div class="col-8"><b> Use a photo that is of the face straight on.</b> </div>
                    </div>
                    <div class="row pb-2 pt-4" style="border-bottom: 2px solid rgb(0, 0, 0);">
                        <div class="col-4 pb-2"><img src="assets\img\step2.png" alt="instruction 2"> </div>
                        <div class="col-8 "> <b>Make sure nothing is obstructing the face.</b> </div>
                    </div>
                    <div class="row pb-2 pt-4">
                        <div class="col-4"><img src="assets\img\step3.png" alt="instruction 3"> </div>
                        <div class="col-8"> <b>Make sure that the lighting is not too dim or too bright.</b> </div>
                    </div>
                    <div class="row" style="padding-bottom: 100px;">
                   <!--  <div class="col-12">
                        <input type="file" name="uploaded_file">
                        <button type="submit" class="btn btn-success">Upload Photo</button> 
                        
                    </div>-->
                    
                    <div style="margin-top:52px;" class="col-12">
    <div class="file-upload">
        <div class="file-upload-container">
            <div class="file-name">
                <i class="file-icon"></i>
                <span id="file-label">CHOOSE FILE</span>
            </div>
            <input type="file" id="file-input" hidden name="uploaded_file">
            <button type="button" class="upload-button" onclick="document.getElementById('file-input').click()">
                <i class="upload-icon"></i>
                <span>UPLOAD</span>
            </button>
        </div>
    </div>
</div>

<script>
document.getElementById('file-input').addEventListener('change', function () {
    if (this.files.length > 0) {
        document.getElementById('file-label').textContent = this.files[0].name; // Display selected file name
        
        let formData = new FormData();
        formData.append('uploaded_file', this.files[0]);

        fetch('upload.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            // Force loading the latest image by appending a timestamp
            const timestamp = new Date().getTime();
            document.getElementById("uploadedImage").src = `image/tryon/input_image.jpg?${timestamp}`;
            
            console.log(data);
            checkStatus();
        })
        .catch(error => console.error('Error:', error));
    }
});
</script>


                 </div>
                </form>
                </div>
            </div>
        </div>
    </div> 
    <!-- Try-On Modal -->
    <div class="modal fade" id="tryOnModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: white; border-radius: 15px; padding: 15px;">
                <!-- 🔹 Top Bar with FA Icons -->
                <div class="d-flex justify-content-between align-items-center px-3 py-2">
                    <img src="assets/img/home.png" alt="Home" style="cursor: pointer; width: 24px; height: 24px;" id="home" data-bs-target="#virtualTryOnModal" data-bs-toggle="modal">
                     <a href="javascript:void(0);" class="<?php echo $wishlist_class; ?> fa-heart fa-lg" 
                    id="wishlist-icon-<?php echo $product_id ?>"
                    style="text-decoration:none;cursor:pointer;padding-right:15px;margin-top:6px;color: red;position: absolute;right: 60px;top: 21px;margin-right:-10px;display:none"
                    onclick="toggleWishlist(<?php echo $product_id; ?>)">
                    </a> 
                    <img src="assets/img/refresh.png" alt="refresh" style="cursor: pointer; width: 24px; height: 24px;position: absolute;right: 37px;top: 15px;" id="refresh" onclick="resetImage();">
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> -->
                    <a href="makeup_tryon.php" id="cross" style="cursor: pointer; text-decoration: none;">
                        <img src="assets/img/cross.png" alt="cross" style="width: 30px; height: 30px;">
                    </a>

                </div>
        
                <!-- 🔹 Image Display Area -->                                                                      
                <div class="text-center" id="static_image">
                    
    <img id="uploadedImage" src="image/tryon/input_image.jpg" alt="Try-On Image" style="width: 100%; height: 100%;">
    
</div>

<div class="text-center" id="compare_image">
 <div class="row" style="margin-top: 2em;">
        <div class="large-8 columns">
            <div class="twentytwenty-container"> 
                <!-- Use PHP to dynamically generate the path to the images -->
                <img id="inputImage" src="image/tryon/input_image.jpg" />
                 <img id="outputImage" src="image/tryon/output_image.jpg" /> 
            </div>
        </div>
        </div>
</div>
                
                
    <div id="categoryProductContainer" class="d-flex" style="max-height: 250px; width: 100%; flex-direction: column;">
        <!-- Left Sidebar for Categories (Initially at the bottom) -->
        <div id="categorySection" class="d-flex justify-content-center" style="overflow-x: auto; margin-top: auto;">
            <div class="option-item text-center p-2" onclick="selectCategory('Lipstick')" id="Lipstick">
                <img src="assets/img/tryon/lipstick.jpg" alt="Lipstick" style="width: 50px; height: 50px;">
                <p>Lipstick</p>
            </div>
            <div class="option-item text-center p-2" onclick="selectCategory('Eyeliner')" id="Eyeliner">
                <img src="assets/img/tryon/eyeliner.jpg" alt="Eyeliner" style="width: 50px; height: 50px;">
                <p>Eyeliner</p>
            </div>
            <div class="option-item text-center p-2" onclick="selectCategory('Eyeshadow')" id="Eyeshadow">
                <img src="assets/img/tryon/eyeshadow.jpg" alt="Eyeshadow" style="width: 50px; height: 50px;">
                <p>Eyeshadow</p>
            </div>
            <div class="option-item text-center p-2" onclick="selectCategory('Blush')" id="Blush">
                <img src="assets/img/tryon/blush.jpg" alt="Blush" style="width: 50px; height: 50px;">
                <p>Blush</p>
            </div>
            <div class="option-item text-center p-2" onclick="selectCategory('Kajal')" id="Kajal">
                <img src="assets/img/tryon/kajal.jpg" alt="Kajal" style="width: 50px; height: 50px;">
                <p>Kajal</p>
            </div>
        </div>

        <!-- Right Side Product Section -->
        <div class="row" style="display: flex; align-items: flex-start;">
    <!-- Left column for back to categories button -->
        
    <button id="backToCategories" class="btn back-button"  onclick="showAllCategories()" style="padding-top: 20px;display: flex;
    top: 56px;
    right: 10px;">
            &lt; 
        </button>


    <!-- Middle column for selected category -->
    <div class="col-2" id="selectedcategory" style="display: flex; justify-content: flex-start;padding-top:35px">
        <!-- The selected category will be moved here -->
      
    </div>

    <!-- Right column for product section -->
    <div id="productSection" class="mt-3 col-8" style="display: flex; overflow-x: auto; white-space: nowrap; max-height: 200px; padding-top: 10px;">
        <!-- Products will be dynamically loaded here -->
    </div>
</div>
<div class="row" id="selectedSection" >
    <!-- Selected Product Section -->
    <div id="selectedProduct" class="col-3" style="display: flex; flex-direction: column; align-items: center;">
        <!-- Selected product will be shown here -->
    </div>

    <!-- Color Section -->
    <div id="colorSection" class="col-8 d-flex align-items-center" style="overflow-x: auto; white-space: nowrap; max-width: 300px;">
    <!-- Colors will be dynamically added here -->
</div>
<style>
    #colorSection::-webkit-scrollbar {
    height: 8px;
}

#colorSection::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

#colorSection::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

#colorSection::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

</div>
<div id="shadesCompareSection" class="d-flex justify-content-center align-items-center mt-4" class="row">
    <div class="col-6">
        <a href="#" id="shadesLink" class="bt" style="text-decoration: none;padding-left: 150px;" onclick="toggleSection('shades')">Shades</a>
    </div>
    <div class="col-6">
        <a href="#" id="compareLink" class="bt" style="text-decoration: none;" onclick="toggleSection('compare')">Compare</a>
    </div>
</div>


<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Image Comparison</h5>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal"></button> -->
                    <a href="makeup_tryon.php" id="cross" style="cursor: pointer; text-decoration: none;">
    <img src="assets/img/cross.png" alt="cross" style="width: 30px; height: 30px;">
</a>

                </div>
                <div class="modal-body">
                    <div class="twentytwenty-container">
                        <img id="inputImage" src="image/tryon/input_image.jpg"  alt="input"/>
                        <img id="outputImage" src="image/tryon/output_image.jpg"  alt="output" />
                    </div>
                </div>
            </div>
        </div>
    </div>


     </div>
        </div>
        
    </div><?php include 'footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>    
<script src="assets/js/jquery.event.move.js"></script>
<script src="assets/js/jquery.twentytwenty.js"></script>
<!-- <link href="assets/css/foundation.css"   rel="stylesheet" type="text/css" />  -->
<link href="assets/css/twentytwenty.css" rel="stylesheet" type="text/css" /> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        
        let output_Image_src="";
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelector('[data-bs-target="#useModelModal"]').addEventListener("click", function () {
            let firstModalEl = document.getElementById("virtualTryOnModal");
            let firstModal = bootstrap.Modal.getInstance(firstModalEl);
            firstModalEl.addEventListener('shown.bs.modal', () => {
    const imgElement = document.getElementById("uploadedImage");
               // imgElement.src = `/Glowing/image/tryon/input_image.jpg?${new Date().getTime()}`;

    
    // Force the browser to load the latest image by appending a timestamp
  //  imgElement.src = `image/tryon/input_image.jpg`;
    imgElement.src = `image/tryon/input_image.jpg?${new Date().getTime()}`;

});
            if (firstModal) {
                firstModalEl.addEventListener("hidden.bs.modal", function () {
                    let secondModalEl = document.getElementById("useModelModal");
                    let secondModal = new bootstrap.Modal(secondModalEl);
                    secondModal.show();
                }, { once: true }); // Ensures the event fires only once

                firstModal.hide();
                var modal = document.getElementById("useModelModal");
                // Ensure modal is triggered only when opened
                modal.addEventListener("shown.bs.modal", function () {
                    var xhr = new XMLHttpRequest();
                    xhr.open("POST", "tryon_wishlist.php", true);
                    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                    xhr.onload = function () {
                        console.log(xhr.responseText); // Debugging: Check if response is received
                    };
                    xhr.send("unset_session=1");
                });
            }
        });

            document.querySelector('[data-bs-target="#virtualTryOnModal"]').addEventListener("click", function () {
               // alert("second");
                let secondModal = bootstrap.Modal.getInstance(document.getElementById("useModelModal"));
                if (secondModal) secondModal.hide();
            });
        });
       function checkStatus()
       {
        // alert('he');
        fetch("uploadstatus.php")
            .then(response => response.json())
            .then(data => {
                if (data.upload_success) {
                    // alert('heyyy');
                    let modal = new bootstrap.Modal(document.getElementById("tryOnModal"));
                   // alert('bbbbeyyy');
                    
                    modal.show(); // Open Try-On Modal
                }
            });
   
        var modal = document.getElementById("virtualTryOnModal");
        modal.addEventListener("hidden.bs.modal", function () {
            document.body.classList.remove("modal-open"); // Remove Bootstrap class that prevents scrolling
            document.querySelectorAll(".modal-backdrop").forEach(el => el.remove());
        });
       }
    document.addEventListener("DOMContentLoaded", function () {
      //s  alert('heyy');
        // Check if PHP session variable is set (via AJAX)
        checkStatus();
    });


    function selectModel(imageURL) {
        let formData = new FormData();
        formData.append("model_image", imageURL);

        fetch("uploadmodel.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            if (data.includes("successfully")) {
                showTryOnModal(imageURL);
            }
        })
        .catch(error => {
            console.error("Error:", error);
        });
    }
    function resetImage() {
        //document.getElementById("uploadedImage").src = "image/tryon/input_image.jpg";
        const timestamp = new Date().getTime();
        document.getElementById("uploadedImage").src = `image/tryon/input_image.jpg?${timestamp}`;
    }

    function showTryOnModal(imageSrc) {
        output_Image_src=imageSrc;
        document.getElementById("uploadedImage").src = imageSrc;
        let modal = new bootstrap.Modal(document.getElementById("tryOnModal"));
        modal.show();
    }
    
    function loadProducts(category) {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "fetch_products.php?category=" + category, true);
    xhr.onload = function () {
        if (xhr.status == 200) {
            var response = JSON.parse(xhr.responseText);
            var productSection = document.getElementById("productSection");
            productSection.innerHTML = '';  // Clear previous products

            response.products.forEach(function (product) {
                var productHTML = `
                    <div class="product-item text-center" onclick="selectProduct(${product.pid}, '${product.image}', '${product.pname}','${product.category}')" 
                        style="display: inline-block; width: 100px; margin-right: 10px; cursor: pointer;">
                        <img src="http://127.0.0.1:8000/storage/${product.image}" alt="${product.pname}" 
                             style="width: 80px; height: 80px; object-fit: cover;">
                        <p style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${product.pname}</p>
                    </div>
                `;
                productSection.innerHTML += productHTML;  
            });
        }
    };
    xhr.send();
}

    function selectCategory(category) {
    let categorySection = document.getElementById("categorySection");
    let selectedCategory = document.getElementById("selectedcategory");
    
    if (categorySection) {
        let categories = categorySection.querySelectorAll('div');
        
        // Loop through categories and hide others
        categories.forEach(function(cat) {
            var categoryId = cat.id;
            if (categoryId !== category) {
                $('#' + categoryId).hide();
            }
        });

        // Move the selected category to the selected category section
        $('#' + category).appendTo(selectedCategory);
        selectedCategory.style.display = 'block';  // Show the selected category section
    }

    // Show the back button
    document.getElementById("backToCategories").style.display = "flex";

    // Optionally, load products for this category
    loadProducts(category);
}

function showAllCategories() {
    document.getElementById("backToCategories").style.display = "none";
    document.getElementById("selectedSection").style.display = "none";
    

    let categorySection = document.getElementById("categorySection");
    let selectedCategory = document.getElementById("selectedcategory");

    // Move back all the categories into the main category section
    let selectedCat = selectedCategory.querySelector('div');
    if (selectedCat) {
        $('#' + selectedCat.id).appendTo(categorySection);
    }

    let categories = categorySection.querySelectorAll('div');
    categories.forEach(function(cat) {
        $(cat).show();
    });

    // Clear the product section
    document.getElementById("productSection").innerHTML = '';
    selectedCategory.style.display = 'none';  // Hide selected category section

    document.querySelectorAll('[id^="wishlist-icon-"]').forEach(icon => {
        icon.style.display = "none";
    });
}
function selectProduct(pid, image, pname,category) {
    let productSection = document.getElementById("productSection");
    let selectedProduct = document.getElementById("selectedProduct");
    let selectedCategory = document.getElementById("selectedcategory");
    // Hide all other products
    productSection.innerHTML = '';
    // Hide the selected category
    if (selectedCategory) {
        selectedCategory.style.display = 'none';
    }

    // Show selected product in a fixed section
    selectedProduct.innerHTML = `
    <div class="text-center">
        <img src="http://127.0.0.1:8000/storage/${image}" alt="${pname}" style="width: 100px; height: 100px; object-fit: cover;">
        <p>${pname.length > 10 ? pname.slice(0, 10) + "..." : pname}</p>
    </div>
`;


    // Fetch colors for this product
    loadColors(pid,category);
}
function loadColors(pid, category) {
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "fetch_colors.php?pid=" + pid, true);
    xhr.onload = function () {
        if (xhr.status == 200) {
            var response = JSON.parse(xhr.responseText);
            var colorSection = document.getElementById("colorSection");
            colorSection.innerHTML = '';  

            response.colors.forEach(function (color) {
                var colorHTML = `
                    <div class="color-circle" style="background-color: ${color.hex_value}; 
                         width: 40px; height: 40px; border-radius: 50%; margin: 5px; 
                         cursor: pointer;"
                         onclick="sendColorToAPI('${color.rgb_value}','${category}')">
                    </div>
                `;
                document.querySelectorAll('[id^="wishlist-icon-"]').forEach(icon => {
        icon.style.display = "inline";
    });
                colorSection.innerHTML += colorHTML;
            });

            // Add scrollbar if more than 3 colors
            if (response.colors.length > 3) {
                colorSection.style.overflowX = "scroll";
            } else {
                colorSection.style.overflowX = "auto";
            }
        }
    };
    xhr.send();
}

function sendColorToAPI(color, category) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "tryonAPI.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var response = JSON.parse(xhr.responseText);
            
            if (response.success) {
                output_Image_src=response.outputImage;
                // ✅ Replace input image with output image
                document.getElementById("uploadedImage").src = response.outputImage;
                // document.getElementById("outputImage").src = response.outputImage;
            } else {
                console.error(response.error);
            }
        }
    };
    xhr.send("color=" + encodeURIComponent(color) + "&category=" + encodeURIComponent(category));
}

        $(function(){
            $(".twentytwenty-container").twentytwenty();
        });
   

function toggleSection(section) {
    let staticImage = document.getElementById("static_image");
    let compareImage = document.getElementById("compare_image");
    let selectedSection = document.getElementById("selectedSection");
    let backButton = document.getElementById("backToCategories");

    if (section === 'shades') {
        staticImage.style.display = 'block';
        compareImage.style.display = 'none';
        selectedSection.style.display = 'flex';
        document.getElementById("shadesCompareSection").style.display = 'none';
        backButton.style.display = 'flex';
    } else if (section === 'compare') {
         
        staticImage.style.display = 'none';
        compareImage.style.display = 'block';
        selectedSection.style.display = 'none';
        document.getElementById("shadesCompareSection").style.display = 'block';
        backButton.style.display = 'none';

        let inputImg = document.getElementById("inputImage");
        let outputImg = document.getElementById("outputImage");
        // inputImg.src = inputImg.src + "?t=" + new Date().getTime();
        // outputImg.src =outputImg.src + "?t=" + new Date().getTime();
        inputImg.src = inputImg.src.split('?')[0] + "?t=" + new Date().getTime();
        outputImg.src = output_Image_src.split('?')[0] + "?t=" + new Date().getTime();

        // Wait for images to load before displaying compare section
        inputImg.onload = outputImg.onload = function () {
            staticImage.style.display = 'none';
            compareImage.style.display = 'block';
            selectedSection.style.display = 'none';
            document.getElementById("shadesCompareSection").style.display = 'block';
            backButton.style.display = 'none';   

            // Ensure twentytwenty initializes properly
            $(document).ready(function () {
                $(".twentytwenty-container[data-orientation!='vertical']").twentytwenty({ default_offset_pct: 0.7 });
                $(".twentytwenty-container[data-orientation='vertical']").twentytwenty({ default_offset_pct: 0.3, orientation: 'vertical' });
            });

        }
    }
}

// $(document).ready(function() {
//     $('#home').click(function() {
//         var modal = $('.modal.show');  // Select the open modal
//         var modalInstance = bootstrap.Modal.getInstance(modal[0]);  // Get the Modal instance
//         modalInstance.hide();  // Programmatically close the modal
//     });
// });
document.getElementById('home').addEventListener('click', function () {
    var tryOnModalEl = document.getElementById('tryOnModal');
    var tryOnModalInstance = bootstrap.Modal.getInstance(tryOnModalEl);

    // Listen for the complete hide event
    tryOnModalEl.addEventListener('hidden.bs.modal', function () {
        var virtualTryOnModal = new bootstrap.Modal(document.getElementById('virtualTryOnModal'));
        virtualTryOnModal.show();
    }, { once: true }); // Ensure this handler runs only once

    tryOnModalInstance.hide();
});


var myModal = document.getElementById('virtualTryOnModal');
    var myModalInstance = new bootstrap.Modal(myModal);

    // Open the Virtual Try-On Modal
    document.getElementById('openVirtualTryOnModal').addEventListener('click', function() {
        myModalInstance.show();
    });

    // Manage modal closing events to handle smooth transitions
    $('#virtualTryOnModal').on('hidden.bs.modal', function () {
        // This ensures that any modals opened after will work properly
        $('#uploadPhotoModal').modal('hide');
        $('#useModelModal').modal('hide');
    });
// function addToWishlist(id) {
//     var xhr = new XMLHttpRequest();
//     xhr.open("POST", "tryon_wishlist.php", true);
//     xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
//     xhr.onreadystatechange = function () {
//         if (xhr.readyState === 4 && xhr.status === 200) {
//             if (xhr.responseText.startsWith("redirect:")) {
//             window.location.href = "login.php"; 
//         }
//         else{
//             alert(xhr.responseText); // Show success or error message
//         }
//         }
//     };

//     xhr.send("product_id=" + id);
// }
function toggleWishlist(id) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "tryon_wishlist.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            console.log("Response: ", xhr.responseText); // Debugging line

            if (xhr.status === 200) {
                var response = xhr.responseText.trim(); // Remove any unwanted spaces

                if (response.startsWith("redirect:")) {
                    window.location.href = "login.php";
                } else if (response === "added") {
                    document.getElementById("wishlist-icon-" + id).classList.remove("far");
                    document.getElementById("wishlist-icon-" + id).classList.add("fas");
                } else if (response === "removed") {
                    document.getElementById("wishlist-icon-" + id).classList.remove("fas");
                    document.getElementById("wishlist-icon-" + id).classList.add("far");
                } else if (response.startsWith("error:")) {
                    alert(response.replace("error:", "").trim()); // Show exact error
                } else {
                    alert("Unexpected response: " + response);
                }
            } else {
                alert("AJAX request failed. Status: " + xhr.status);
            }
        }
    };

    xhr.send("product_id=" + id);
}

</script>

