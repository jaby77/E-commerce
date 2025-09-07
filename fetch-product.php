<?php
include("connect.php");
session_start();
// Example user info - replace with your actual session/user logic
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$userImage = isset($_SESSION['user_image']) ? $_SESSION['user_image'] : 'default-user.png'; // default profile image
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product Page with Chatbot</title>

  <!-- Bootstrap & jQuery -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <audio id="chat-sound" src="https://cdn.pixabay.com/download/audio/2022/03/15/audio_c52f6cdbf3.mp3?filename=interface-click-124054.mp3" preload="auto"></audio>

  <style>
    /* Chatbot Styles */
    #chatbot-toggle {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background-color: #dc3545;
      color: #fff;
      border: none;
      border-radius: 50px;
      padding: 12px 20px;
      font-size: 16px;
      z-index: 9999;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }

    #chatbot-toggle:hover {
      background-color: #c82333;
    }

    #chatbot-box {
      position: fixed;
      bottom: 90px;
      right: 25px;
      width: 300px;
      height: 400px;
      background-color: #f8f9fa;
      border-radius: 10px;
      display: none;
      flex-direction: column;
      box-shadow: 0 0 15px rgba(0,0,0,0.2);
      z-index: 9999;
    }

    #chatbot-header {
      background-color: #dc3545;
      color: #fff;
      padding: 10px;
      text-align: center;
      font-weight: bold;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    #chatbot-messages {
      flex: 1;
      padding: 10px;
      overflow-y: auto;
      font-size: 14px;
      background-color: #fff;
    }

    .bot-message, .user-message {
      margin: 8px 0;
      padding: 8px 12px;
      border-radius: 15px;
      max-width: 80%;
    }

    .bot-message {
      background-color: #e2e3e5;
      align-self: flex-start;
    }

    .user-message {
      background-color: #ffc107;
      align-self: flex-end;
    }

    #chatbot-input {
      display: flex;
      border-top: 1px solid #ccc;
      background: #fff;
    }

    #chatbot-input input {
      flex: 1;
      border: none;
      padding: 10px;
      outline: none;
    }

    #chatbot-input button {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 10px 15px;
    }
  </style>
</head>

<body>
 <header class="bg-dark text-white d-flex justify-content-between align-items-center py-3 px-4 mb-4" style="font-weight:bold; font-size: 1.4rem; letter-spacing: 1.5px;">
  <div>
    TECHtonic: Performance and Protection, Perfected.
  </div>
  <div class="d-flex align-items-center user-profile">
    <span class="me-2" style="font-size: 1rem;">Welcome, <strong><?= htmlspecialchars($username) ?></strong></span>
    <img src="images/user.jpg" alt="Profile" class="rounded-circle" style="width:40px; height:40px; object-fit:cover; border: 2px solid #fff;">
  </div>
</header>

<div class="container mt-4">
  <div class="float-left w-100">
    <div class="row">
      <div id="message"></div>

      <?php
      $sql_product = "SELECT * FROM tbl_product ORDER BY productID";
      $result_profile = mysqli_query($con, $sql_product);

      if (mysqli_num_rows($result_profile) > 0) {
        while ($row = mysqli_fetch_array($result_profile)) {
          ?>
          <div class="col-sm-3 mb-4">
            <div class="card h-100 shadow-lg"
                 style="background: radial-gradient(circle, rgba(183,28,28,1) 0%, rgba(66,0,0,1) 100%);
                        border-radius: 25px; border: 3px solid #000000; width: 230px; color: white;">
              <div class="d-flex" style="padding-top: 20px;">
                <img src="images/<?php echo $row['imagename']; ?>" class="img-fluid card-img"
                     alt="<?php echo $row['productname']; ?>" style="margin:auto; width:200px; height:200px;">
              </div>

              <div class="card-body">
                <h4 class="card-title"><?php echo $row['productname']; ?></h4>
                <p class="card-text">
                  Php. <span><?php echo $row['price']; ?></span> each
                </p>
                <a href="#" class="view-product btn btn-primary btn-block"
                   data-id="<?php echo $row['productID']; ?>" data-bs-toggle='modal' data-bs-target='#product-modal-view'>
                  Review
                </a>
              </div>

              <div class="card-footer p-2">
                <form action="" class="form-submit">
                  <div class="row p-2">
                    <div class="col-md-6 py-1 pl-1"><b style="color: red;">Quantity:</b></div>
                    <div class="col-md-6">
                      <input type="number" class="form-control quantity" value="1" min="1">
                    </div>
                  </div>
                  <input type="hidden" class="productID" value="<?= $row['productID'] ?>">
                  <input type="hidden" class="productname" value="<?= $row['productname'] ?>">
                  <input type="hidden" class="price" value="<?= $row['price'] ?>">
                  <input type="hidden" class="imagename" value="<?= $row['imagename'] ?>">
                  <button class="btn btn-info btn-block addItemBtn">
                    <i class="fas fa-cart-plus"></i>&nbsp;&nbsp;Add to cart
                  </button>
                </form>
              </div>
            </div>
          </div>
          <?php
        }
      }
      ?>
    </div>
  </div>
</div>

<!-- Chatbot Toggle Button -->
<button id="chatbot-toggle" title="Chat with us">
  <i class="fas fa-comment-dots"></i>
</button>

<!-- Chatbot Box -->
<div id="chatbot-box">
  <div id="chatbot-header">
    🤖 Customers Service - TECHto
    <span id="chatbot-close">&times;</span>
  </div>
  <div id="chatbot-messages">
    <div class="bot-message">Hello! How can I assist you today? 😊</div>
  </div>
  <div id="chatbot-input">
    <input type="text" id="chat-input" placeholder="Type a message..." />
    <button id="send-chat"><i class="fas fa-paper-plane"></i></button>
  </div>
</div>

<!-- Sound effect -->
<audio id="chat-sound" src="https://cdn.pixabay.com/download/audio/2022/03/15/audio_c52f6cdbf3.mp3" preload="auto"></audio>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<<style>
  @media (max-width: 576px) {
  header .user-profile span {
    display: none; /* Hide username on very small screens */
  }
  header .user-profile img {
    width: 35px;
    height: 35px;
  }
}

  #chatbot-toggle {
    position: fixed;
    bottom: 25px;
    right: 25px;
    background-color: #dc3545;
    color: #fff;
    border: none;
    border-radius: 50%;
    padding: 15px 18px;
    font-size: 22px;
    z-index: 10000;
    cursor: pointer;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    animation: bounceIn 0.8s ease;
  }

  #chatbot-box {
    position: fixed;
    bottom: 95px;
    right: 25px;
    width: 320px;
    max-height: 440px;
    background-color: #fff;
    border-radius: 10px;
    display: none;
    flex-direction: column;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
    z-index: 9999;
    overflow: hidden;
    transform: scale(0.9);
    opacity: 0;
    transition: all 0.3s ease;
  }

  #chatbot-box.active {
    display: flex;
    opacity: 1;
    transform: scale(1);
  }

  #chatbot-header {
    background-color: #dc3545;
    color: white;
    padding: 10px;
    font-weight: bold;
    position: relative;
  }

  #chatbot-close {
    position: absolute;
    top: 10px;
    right: 15px;
    cursor: pointer;
    font-size: 18px;
  }

  #chatbot-messages {
    padding: 10px;
    overflow-y: auto;
    flex: 1;
    height: 280px;
    font-size: 14px;
    background: #f9f9f9;
    display: flex;
    flex-direction: column;
  }

  .bot-message, .user-message {
    margin: 6px 0;
    padding: 10px 14px;
    border-radius: 15px;
    max-width: 75%;
    line-height: 1.4;
    word-wrap: break-word;
  }

  .bot-message {
    background-color: #e0e0e0;
    align-self: flex-start;
  }

  .user-message {
    background-color: #ffc107;
    align-self: flex-end;
  }

  .typing {
    background: #ddd;
    font-style: italic;
    font-size: 13px;
    color: #555;
  }

  #chatbot-input {
    display: flex;
    border-top: 1px solid #ccc;
  }

  #chatbot-input input {
    flex: 1;
    padding: 10px;
    border: none;
    outline: none;
    font-size: 14px;
  }

  #chatbot-input button {
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 10px 15px;
  }

  @keyframes bounceIn {
    from { transform: scale(0.5); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
  }

  @media (max-width: 480px) {
    #chatbot-box {
      width: 95%;
      right: 10px;
    }
  }
</style>
<!-- Scripts -->
<script>

  $(".view-product").click(function () {
    var view = $(this).data('id');
    $.ajax({
      url: 'view-product.php',
      type: 'POST',
      data: {view: view},
      success: function (response) {
        $('.view').html(response);
        $('#product-modal-view').modal('show');
      }
    });
  });

  // Add to cart
  $(".addItemBtn").click(function (e) {
    e.preventDefault();
    var $form = $(this).closest(".form-submit");
    var productID = $form.find(".productID").val();
    var productname = $form.find(".productname").val();
    var price = $form.find(".price").val();
    var quantity = $form.find(".quantity").val();
    var imagename = $form.find(".imagename").val();

    $.ajax({
      url: 'cart.php',
      type: 'POST',
      data: {
        productID: productID,
        productname: productname,
        price: price,
        quantity: quantity,
        imagename: imagename
      },
      success: function (response) {
        $("#message").html(response);
        window.scrollTo(0, 0);
      }
    });
  });

 $(document).ready(function () {
    const $chatbox = $("#chatbot-box");

    // Toggle open/close
    $("#chatbot-toggle").click(function () {
      $chatbox.toggleClass("active");
      $("#chat-input").focus();
    });

    $("#chatbot-close").click(function () {
      $chatbox.removeClass("active");
    });

    // Close when clicking outside
    $(document).on("click", function (e) {
      if (!$chatbox.is(e.target) && $chatbox.has(e.target).length === 0 && !$("#chatbot-toggle").is(e.target)) {
        $chatbox.removeClass("active");
      }
    });

    // Send chat message
    $("#send-chat").click(sendChatMessage);
    $("#chat-input").keypress(function (e) {
      if (e.which === 13) sendChatMessage();
    });

    function sendChatMessage() {
      const input = $("#chat-input").val().trim();
      if (!input) return;

      $("#chatbot-messages").append(`<div class="user-message">${input}</div>`);
      $("#chat-input").val('');
      scrollToBottom();

      setTimeout(() => {
        $("#chatbot-messages").append(`<div class="bot-message typing">Typing<span class="dot">.</span><span class="dot">.</span><span class="dot">.</span></div>`);
        scrollToBottom();

        setTimeout(() => {
          $(".typing").remove();
          const reply = getBotReply(input);
          document.getElementById("chat-sound").play();
          $("#chatbot-messages").append(`<div class="bot-message">${reply}</div>`);
          scrollToBottom();
        }, 1000);
      }, 300);
    }

    function scrollToBottom() {
      const chatBox = $("#chatbot-messages")[0];
      chatBox.scrollTop = chatBox.scrollHeight;
    }

    function getBotReply(msg) {
      msg = msg.toLowerCase();
      if (msg.includes("hello") || msg.includes("hi")) return "Hello! 👋 How can I help you?";
      if (msg.includes("voucher")) return "You can try these: LESS100, DISCOUNT10, FREESHIP.";
      if (msg.includes("order")) return "Add items to your cart and click Checkout!";
      if (msg.includes("payment")) return "We accept GCash, PayPal, Bank Transfer, and COD.";
      if (msg.includes("shipping")) return "We deliver nationwide via trusted couriers.";
      if (msg.includes("contact")) return "You can reach us at <br>Email: Techtonic@gmail.com <br> Mobile Number: 09638580777 <br> FB Account: Jaby Maverick Lasquite <br> FB page: Techtonic Legit Shop 📧";
      return "I'm here to help! Ask about orders, payments, or products. 😊";
    }
  });
</script>

</body>
</html>
