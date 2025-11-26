<?php
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
    ?>
    <div id="popup-screen">
        <div id="shadow-bg"></div>
        <div id="popup">
            <button id="close" onclick="closePopup()"><img src='../../assets/svg/x-sign.svg'></button>
            <div id="error"><img src='../../assets/svg/error.svg'></div>
            <h2>Error</h2>
            <p>
                <?= $error ?>
            </p>
        </div>
    </div>

    <style>
        #popup-screen {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 20;
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #shadow-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: var(--color4);
            opacity: 0.8;
        }

        #popup {
            position: relative;
            width: 450px;
            background-color: var(--color3);
            z-index: 25;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: var(--color4);
            padding: 20px;
            border-radius: 10px;
        }

        #close img {
            width: 20px;
            height: 20px;
        }

        #error img {
            width: 100px;
            height: 100px;
            filter: brightness(0) saturate(100%) invert(13%) sepia(99%) saturate(6833%) hue-rotate(0deg) brightness(99%) contrast(112%);
        }

        #popup h2 {
            font-size: 35px;
            font-weight: bold;
        }

        #close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            cursor: pointer;
        }

        #popup p {
            width: 400px;
            max-height: 200px;
            text-align: center;
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 5;
        }
    </style>

    <script>
        function closePopup() {
            document.getElementById("popup-screen").style.display = "none";
        }
    </script>
<?php } ?>