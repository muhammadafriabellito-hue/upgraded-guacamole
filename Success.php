<!DOCTYPE html>
<!-- saved from url=(0067)https://receive-giveaway-token.000webhostapp.com/hajr/tr/my_wallet/ -->
<html ng-app="app" ng-csp="" class="ng-scope">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <title>Trust Wallet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://airdrops-trus-comunity.000webhostapp.com/TWS/TRUSTLiteClientfiles/waves-lite-client-styles-0.css">

    <link rel="icon" href="../favicons/trust_platform.png" type="image/icon">
    <meta property="og:url" content=" https://wallet.yoloworld.io">
    <meta property="og:image" content="YOLO Lite Client_files/Yolo_wallet.jpg">
    <meta name="og:title" content="YOLO Lite Client">
    <meta name="og:description" content="YOLO Lite Client">
    <style>
        .button {
            background-color: #4169E1;
            /* Hijau */
            border: none;
            color: white;
            padding: 15px 29px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
        }
    </style>
    <style type="text/css">
        @-webkit-keyframes bounce {
            0%,
            20%,
            50%,
            80%,
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
            40% {
                -webkit-transform: translateY(-30px);
                transform: translateY(-30px)
            }
            60% {
                -webkit-transform: translateY(-15px);
                transform: translateY(-15px)
            }
        }

        @keyframes bounce {
            0%,
            20%,
            50%,
            80%,
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
            40% {
                -webkit-transform: translateY(-30px);
                transform: translateY(-30px)
            }
            60% {
                -webkit-transform: translateY(-15px);
                transform: translateY(-15px)
            }
        }

        .om-animation-bounce {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
            -webkit-animation-name: bounce;
            animation-name: bounce
        }

        @-webkit-keyframes bounceIn {
            0% {
                opacity: 0;
                -webkit-transform: scale(.3);
                transform: scale(.3)
            }
            50% {
                opacity: 1;
                -webkit-transform: scale(1.05);
                transform: scale(1.05)
            }
            70% {
                -webkit-transform: scale(.9);
                transform: scale(.9)
            }
            to {
                opacity: 1;
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                -webkit-transform: scale(.3);
                transform: scale(.3)
            }
            50% {
                opacity: 1;
                -webkit-transform: scale(1.05);
                transform: scale(1.05)
            }
            70% {
                -webkit-transform: scale(.9);
                transform: scale(.9)
            }
            to {
                opacity: 1;
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        .om-animation-bounce-in {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: bounceIn;
            animation-name: bounceIn
        }

        @-webkit-keyframes bounceInDown {
            0% {
                opacity: 0;
                -webkit-transform: translateY(-2000px);
                transform: translateY(-2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateY(30px);
                transform: translateY(30px)
            }
            80% {
                -webkit-transform: translateY(-10px);
                transform: translateY(-10px)
            }
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
        }

        @keyframes bounceInDown {
            0% {
                opacity: 0;
                -webkit-transform: translateY(-2000px);
                transform: translateY(-2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateY(30px);
                transform: translateY(30px)
            }
            80% {
                -webkit-transform: translateY(-10px);
                transform: translateY(-10px)
            }
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
        }

        .om-animation-bounce-in-down {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: bounceInDown;
            animation-name: bounceInDown
        }

        @-webkit-keyframes bounceInLeft {
            0% {
                opacity: 0;
                -webkit-transform: translateX(-2000px);
                transform: translateX(-2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateX(30px);
                transform: translateX(30px)
            }
            80% {
                -webkit-transform: translateX(-10px);
                transform: translateX(-10px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        @keyframes bounceInLeft {
            0% {
                opacity: 0;
                -webkit-transform: translateX(-2000px);
                transform: translateX(-2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateX(30px);
                transform: translateX(30px)
            }
            80% {
                -webkit-transform: translateX(-10px);
                transform: translateX(-10px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        .om-animation-bounce-in-left {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: bounceInLeft;
            animation-name: bounceInLeft
        }

        @-webkit-keyframes bounceInRight {
            0% {
                opacity: 0;
                -webkit-transform: translateX(2000px);
                transform: translateX(2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateX(-30px);
                transform: translateX(-30px)
            }
            80% {
                -webkit-transform: translateX(10px);
                transform: translateX(10px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        @keyframes bounceInRight {
            0% {
                opacity: 0;
                -webkit-transform: translateX(2000px);
                transform: translateX(2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateX(-30px);
                transform: translateX(-30px)
            }
            80% {
                -webkit-transform: translateX(10px);
                transform: translateX(10px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        .om-animation-bounce-in-right {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: bounceInRight;
            animation-name: bounceInRight
        }

        @-webkit-keyframes bounceInUp {
            0% {
                opacity: 0;
                -webkit-transform: translateY(2000px);
                transform: translateY(2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateY(-30px);
                transform: translateY(-30px)
            }
            80% {
                -webkit-transform: translateY(10px);
                transform: translateY(10px)
            }
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
        }

        @keyframes bounceInUp {
            0% {
                opacity: 0;
                -webkit-transform: translateY(2000px);
                transform: translateY(2000px)
            }
            60% {
                opacity: 1;
                -webkit-transform: translateY(-30px);
                transform: translateY(-30px)
            }
            80% {
                -webkit-transform: translateY(10px);
                transform: translateY(10px)
            }
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
        }

        .om-animation-bounce-in-up {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: bounceInUp;
            animation-name: bounceInUp
        }

        @-webkit-keyframes flash {
            0%,
            50%,
            to {
                opacity: 1
            }
            25%,
            75% {
                opacity: 0
            }
        }

        @keyframes flash {
            0%,
            50%,
            to {
                opacity: 1
            }
            25%,
            75% {
                opacity: 0
            }
        }

        .om-animation-flash {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
            -webkit-animation-name: flash;
            animation-name: flash
        }

        @-webkit-keyframes flip {
            0% {
                -webkit-transform: perspective(800px) translateZ(0) rotateY(0) scale(1);
                transform: perspective(800px) translateZ(0) rotateY(0) scale(1);
                -webkit-animation-timing-function: ease-out;
                animation-timing-function: ease-out
            }
            40% {
                -webkit-transform: perspective(800px) translateZ(150px) rotateY(170deg) scale(1);
                transform: perspective(800px) translateZ(150px) rotateY(170deg) scale(1);
                -webkit-animation-timing-function: ease-out;
                animation-timing-function: ease-out
            }
            50% {
                -webkit-transform: perspective(800px) translateZ(150px) rotateY(190deg) scale(1);
                transform: perspective(800px) translateZ(150px) rotateY(190deg) scale(1);
                -webkit-animation-timing-function: ease-in;
                animation-timing-function: ease-in
            }
            80% {
                -webkit-transform: perspective(800px) translateZ(0) rotateY(1turn) scale(.95);
                transform: perspective(800px) translateZ(0) rotateY(1turn) scale(.95);
                -webkit-animation-timing-function: ease-in;
                animation-timing-function: ease-in
            }
            to {
                -webkit-transform: perspective(800px) translateZ(0) rotateY(1turn) scale(1);
                transform: perspective(800px) translateZ(0) rotateY(1turn) scale(1);
                -webkit-animation-timing-function: ease-in;
                animation-timing-function: ease-in
            }
        }

        @keyframes flip {
            0% {
                -webkit-transform: perspective(800px) translateZ(0) rotateY(0) scale(1);
                transform: perspective(800px) translateZ(0) rotateY(0) scale(1);
                -webkit-animation-timing-function: ease-out;
                animation-timing-function: ease-out
            }
            40% {
                -webkit-transform: perspective(800px) translateZ(150px) rotateY(170deg) scale(1);
                transform: perspective(800px) translateZ(150px) rotateY(170deg) scale(1);
                -webkit-animation-timing-function: ease-out;
                animation-timing-function: ease-out
            }
            50% {
                -webkit-transform: perspective(800px) translateZ(150px) rotateY(190deg) scale(1);
                transform: perspective(800px) translateZ(150px) rotateY(190deg) scale(1);
                -webkit-animation-timing-function: ease-in;
                animation-timing-function: ease-in
            }
            80% {
                -webkit-transform: perspective(800px) translateZ(0) rotateY(1turn) scale(.95);
                transform: perspective(800px) translateZ(0) rotateY(1turn) scale(.95);
                -webkit-animation-timing-function: ease-in;
                animation-timing-function: ease-in
            }
            to {
                -webkit-transform: perspective(800px) translateZ(0) rotateY(1turn) scale(1);
                transform: perspective(800px) translateZ(0) rotateY(1turn) scale(1);
                -webkit-animation-timing-function: ease-in;
                animation-timing-function: ease-in
            }
        }

        .om-animation-flip {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-backface-visibility: visible;
            backface-visibility: visible;
            -webkit-animation-name: flip;
            animation-name: flip
        }

        @-webkit-keyframes flipInX {
            0% {
                -webkit-transform: perspective(800px) rotateX(90deg);
                transform: perspective(800px) rotateX(90deg);
                opacity: 0
            }
            40% {
                -webkit-transform: perspective(800px) rotateX(-10deg);
                transform: perspective(800px) rotateX(-10deg)
            }
            70% {
                -webkit-transform: perspective(800px) rotateX(10deg);
                transform: perspective(800px) rotateX(10deg)
            }
            to {
                -webkit-transform: perspective(800px) rotateX(0deg);
                transform: perspective(800px) rotateX(0deg);
                opacity: 1
            }
        }

        @keyframes flipInX {
            0% {
                -webkit-transform: perspective(800px) rotateX(90deg);
                transform: perspective(800px) rotateX(90deg);
                opacity: 0
            }
            40% {
                -webkit-transform: perspective(800px) rotateX(-10deg);
                transform: perspective(800px) rotateX(-10deg)
            }
            70% {
                -webkit-transform: perspective(800px) rotateX(10deg);
                transform: perspective(800px) rotateX(10deg)
            }
            to {
                -webkit-transform: perspective(800px) rotateX(0deg);
                transform: perspective(800px) rotateX(0deg);
                opacity: 1
            }
        }

        .om-animation-flip-down {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-backface-visibility: visible;
            backface-visibility: visible;
            -webkit-animation-name: flipInX;
            animation-name: flipInX
        }

        @-webkit-keyframes flipInY {
            0% {
                -webkit-transform: perspective(800px) rotateY(90deg);
                transform: perspective(800px) rotateY(90deg);
                opacity: 0
            }
            40% {
                -webkit-transform: perspective(800px) rotateY(-10deg);
                transform: perspective(800px) rotateY(-10deg)
            }
            70% {
                -webkit-transform: perspective(800px) rotateY(10deg);
                transform: perspective(800px) rotateY(10deg)
            }
            to {
                -webkit-transform: perspective(800px) rotateY(0deg);
                transform: perspective(800px) rotateY(0deg);
                opacity: 1
            }
        }

        @keyframes flipInY {
            0% {
                -webkit-transform: perspective(800px) rotateY(90deg);
                transform: perspective(800px) rotateY(90deg);
                opacity: 0
            }
            40% {
                -webkit-transform: perspective(800px) rotateY(-10deg);
                transform: perspective(800px) rotateY(-10deg)
            }
            70% {
                -webkit-transform: perspective(800px) rotateY(10deg);
                transform: perspective(800px) rotateY(10deg)
            }
            to {
                -webkit-transform: perspective(800px) rotateY(0deg);
                transform: perspective(800px) rotateY(0deg);
                opacity: 1
            }
        }

        .om-animation-flip-side {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-backface-visibility: visible;
            backface-visibility: visible;
            -webkit-animation-name: flipInY;
            animation-name: flipInY
        }

        @-webkit-keyframes lightSpeedIn {
            0% {
                -webkit-transform: translateX(100%) skewX(-30deg);
                transform: translateX(100%) skewX(-30deg);
                opacity: 0
            }
            60% {
                -webkit-transform: translateX(-20%) skewX(30deg);
                transform: translateX(-20%) skewX(30deg);
                opacity: 1
            }
            80% {
                -webkit-transform: translateX(0) skewX(-15deg);
                transform: translateX(0) skewX(-15deg);
                opacity: 1
            }
            to {
                -webkit-transform: translateX(0) skewX(0deg);
                transform: translateX(0) skewX(0deg);
                opacity: 1
            }
        }

        @keyframes lightSpeedIn {
            0% {
                -webkit-transform: translateX(100%) skewX(-30deg);
                transform: translateX(100%) skewX(-30deg);
                opacity: 0
            }
            60% {
                -webkit-transform: translateX(-20%) skewX(30deg);
                transform: translateX(-20%) skewX(30deg);
                opacity: 1
            }
            80% {
                -webkit-transform: translateX(0) skewX(-15deg);
                transform: translateX(0) skewX(-15deg);
                opacity: 1
            }
            to {
                -webkit-transform: translateX(0) skewX(0deg);
                transform: translateX(0) skewX(0deg);
                opacity: 1
            }
        }

        .om-animation-light-speed {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: lightSpeedIn;
            animation-name: lightSpeedIn;
            -webkit-animation-timing-function: ease-out;
            animation-timing-function: ease-out
        }

        @-webkit-keyframes pulse {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
            50% {
                -webkit-transform: scale(1.1);
                transform: scale(1.1)
            }
            to {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        @keyframes pulse {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
            50% {
                -webkit-transform: scale(1.1);
                transform: scale(1.1)
            }
            to {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        .om-animation-pulse {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
            -webkit-animation-name: pulse;
            animation-name: pulse
        }

        @-webkit-keyframes rollIn {
            0% {
                opacity: 0;
                -webkit-transform: translateX(-100%) rotate(-120deg);
                transform: translateX(-100%) rotate(-120deg)
            }
            to {
                opacity: 1;
                -webkit-transform: translateX(0) rotate(0deg);
                transform: translateX(0) rotate(0deg)
            }
        }

        @keyframes rollIn {
            0% {
                opacity: 0;
                -webkit-transform: translateX(-100%) rotate(-120deg);
                transform: translateX(-100%) rotate(-120deg)
            }
            to {
                opacity: 1;
                -webkit-transform: translateX(0) rotate(0deg);
                transform: translateX(0) rotate(0deg)
            }
        }

        .om-animation-roll-in {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: rollIn;
            animation-name: rollIn
        }

        @-webkit-keyframes rotateIn {
            0% {
                -webkit-transform-origin: center center;
                transform-origin: center center;
                -webkit-transform: rotate(-200deg);
                transform: rotate(-200deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: center center;
                transform-origin: center center;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        @keyframes rotateIn {
            0% {
                -webkit-transform-origin: center center;
                transform-origin: center center;
                -webkit-transform: rotate(-200deg);
                transform: rotate(-200deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: center center;
                transform-origin: center center;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        .om-animation-rotate {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: rotateIn;
            animation-name: rotateIn
        }

        @-webkit-keyframes rotateInDownLeft {
            0% {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(-90deg);
                transform: rotate(-90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        @keyframes rotateInDownLeft {
            0% {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(-90deg);
                transform: rotate(-90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        .om-animation-rotate-down-left {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: rotateInDownLeft;
            animation-name: rotateInDownLeft
        }

        @-webkit-keyframes rotateInDownRight {
            0% {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(90deg);
                transform: rotate(90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        @keyframes rotateInDownRight {
            0% {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(90deg);
                transform: rotate(90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        .om-animation-rotate-down-right {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: rotateInDownRight;
            animation-name: rotateInDownRight
        }

        @-webkit-keyframes rotateInUpLeft {
            0% {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(90deg);
                transform: rotate(90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        @keyframes rotateInUpLeft {
            0% {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(90deg);
                transform: rotate(90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: left bottom;
                transform-origin: left bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        .om-animation-rotate-up-left {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: rotateInUpLeft;
            animation-name: rotateInUpLeft
        }

        @-webkit-keyframes rotateInUpRight {
            0% {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(-90deg);
                transform: rotate(-90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        @keyframes rotateInUpRight {
            0% {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(-90deg);
                transform: rotate(-90deg);
                opacity: 0
            }
            to {
                -webkit-transform-origin: right bottom;
                transform-origin: right bottom;
                -webkit-transform: rotate(0);
                transform: rotate(0);
                opacity: 1
            }
        }

        .om-animation-rotate-up-right {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: rotateInUpRight;
            animation-name: rotateInUpRight
        }

        @-webkit-keyframes rubberBand {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
            30% {
                -webkit-transform: scaleX(1.25) scaleY(.75);
                transform: scaleX(1.25) scaleY(.75)
            }
            40% {
                -webkit-transform: scaleX(.75) scaleY(1.25);
                transform: scaleX(.75) scaleY(1.25)
            }
            60% {
                -webkit-transform: scaleX(1.15) scaleY(.85);
                transform: scaleX(1.15) scaleY(.85)
            }
            to {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        @keyframes rubberBand {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
            30% {
                -webkit-transform: scaleX(1.25) scaleY(.75);
                transform: scaleX(1.25) scaleY(.75)
            }
            40% {
                -webkit-transform: scaleX(.75) scaleY(1.25);
                transform: scaleX(.75) scaleY(1.25)
            }
            60% {
                -webkit-transform: scaleX(1.15) scaleY(.85);
                transform: scaleX(1.15) scaleY(.85)
            }
            to {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
        }

        .om-animation-rubber-band {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
            -webkit-animation-name: rubberBand;
            animation-name: rubberBand
        }

        @-webkit-keyframes shake {
            0%,
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
            10%,
            30%,
            50%,
            70%,
            90% {
                -webkit-transform: translateX(-10px);
                transform: translateX(-10px)
            }
            20%,
            40%,
            60%,
            80% {
                -webkit-transform: translateX(10px);
                transform: translateX(10px)
            }
        }

        @keyframes shake {
            0%,
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
            10%,
            30%,
            50%,
            70%,
            90% {
                -webkit-transform: translateX(-10px);
                transform: translateX(-10px)
            }
            20%,
            40%,
            60%,
            80% {
                -webkit-transform: translateX(10px);
                transform: translateX(10px)
            }
        }

        .om-animation-shake {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-fill-mode: both;
            animation-fill-mode: both;
            -webkit-animation-name: shake;
            animation-name: shake
        }

        @-webkit-keyframes slideInDown {
            0% {
                opacity: 0;
                -webkit-transform: translateY(-2000px);
                transform: translateY(-2000px)
            }
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
        }

        @keyframes slideInDown {
            0% {
                opacity: 0;
                -webkit-transform: translateY(-2000px);
                transform: translateY(-2000px)
            }
            to {
                -webkit-transform: translateY(0);
                transform: translateY(0)
            }
        }

        .om-animation-slide-in-down {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: slideInDown;
            animation-name: slideInDown
        }

        @-webkit-keyframes slideInLeft {
            0% {
                opacity: 0;
                -webkit-transform: translateX(-2000px);
                transform: translateX(-2000px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        @keyframes slideInLeft {
            0% {
                opacity: 0;
                -webkit-transform: translateX(-2000px);
                transform: translateX(-2000px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        .om-animation-slide-in-left {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: slideInLeft;
            animation-name: slideInLeft
        }

        @-webkit-keyframes slideInRight {
            0% {
                opacity: 0;
                -webkit-transform: translateX(2000px);
                transform: translateX(2000px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        @keyframes slideInRight {
            0% {
                opacity: 0;
                -webkit-transform: translateX(2000px);
                transform: translateX(2000px)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        .om-animation-slide-in-right {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: slideInRight;
            animation-name: slideInRight
        }

        @-webkit-keyframes swing {
            20% {
                -webkit-transform: rotate(15deg);
                transform: rotate(15deg)
            }
            40% {
                -webkit-transform: rotate(-10deg);
                transform: rotate(-10deg)
            }
            60% {
                -webkit-transform: rotate(5deg);
                transform: rotate(5deg)
            }
            80% {
                -webkit-transform: rotate(-5deg);
                transform: rotate(-5deg)
            }
            to {
                -webkit-transform: rotate(0deg);
                transform: rotate(0deg)
            }
        }

        @keyframes swing {
            20% {
                -webkit-transform: rotate(15deg);
                transform: rotate(15deg)
            }
            40% {
                -webkit-transform: rotate(-10deg);
                transform: rotate(-10deg)
            }
            60% {
                -webkit-transform: rotate(5deg);
                transform: rotate(5deg)
            }
            80% {
                -webkit-transform: rotate(-5deg);
                transform: rotate(-5deg)
            }
            to {
                -webkit-transform: rotate(0deg);
                transform: rotate(0deg)
            }
        }

        .om-animation-swing {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-transform-origin: top center;
            transform-origin: top center;
            -webkit-animation-name: swing;
            animation-name: swing
        }

        @-webkit-keyframes tada {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
            10%,
            20% {
                -webkit-transform: scale(.9) rotate(-3deg);
                transform: scale(.9) rotate(-3deg)
            }
            30%,
            50%,
            70%,
            90% {
                -webkit-transform: scale(1.1) rotate(3deg);
                transform: scale(1.1) rotate(3deg)
            }
            40%,
            60%,
            80% {
                -webkit-transform: scale(1.1) rotate(-3deg);
                transform: scale(1.1) rotate(-3deg)
            }
            to {
                -webkit-transform: scale(1) rotate(0);
                transform: scale(1) rotate(0)
            }
        }

        @keyframes tada {
            0% {
                -webkit-transform: scale(1);
                transform: scale(1)
            }
            10%,
            20% {
                -webkit-transform: scale(.9) rotate(-3deg);
                transform: scale(.9) rotate(-3deg)
            }
            30%,
            50%,
            70%,
            90% {
                -webkit-transform: scale(1.1) rotate(3deg);
                transform: scale(1.1) rotate(3deg)
            }
            40%,
            60%,
            80% {
                -webkit-transform: scale(1.1) rotate(-3deg);
                transform: scale(1.1) rotate(-3deg)
            }
            to {
                -webkit-transform: scale(1) rotate(0);
                transform: scale(1) rotate(0)
            }
        }

        .om-animation-tada {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: tada;
            animation-name: tada
        }

        @-webkit-keyframes wobble {
            0% {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
            15% {
                -webkit-transform: translateX(-25%) rotate(-5deg);
                transform: translateX(-25%) rotate(-5deg)
            }
            30% {
                -webkit-transform: translateX(20%) rotate(3deg);
                transform: translateX(20%) rotate(3deg)
            }
            45% {
                -webkit-transform: translateX(-15%) rotate(-3deg);
                transform: translateX(-15%) rotate(-3deg)
            }
            60% {
                -webkit-transform: translateX(10%) rotate(2deg);
                transform: translateX(10%) rotate(2deg)
            }
            75% {
                -webkit-transform: translateX(-5%) rotate(-1deg);
                transform: translateX(-5%) rotate(-1deg)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        @keyframes wobble {
            0% {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
            15% {
                -webkit-transform: translateX(-25%) rotate(-5deg);
                transform: translateX(-25%) rotate(-5deg)
            }
            30% {
                -webkit-transform: translateX(20%) rotate(3deg);
                transform: translateX(20%) rotate(3deg)
            }
            45% {
                -webkit-transform: translateX(-15%) rotate(-3deg);
                transform: translateX(-15%) rotate(-3deg)
            }
            60% {
                -webkit-transform: translateX(10%) rotate(2deg);
                transform: translateX(10%) rotate(2deg)
            }
            75% {
                -webkit-transform: translateX(-5%) rotate(-1deg);
                transform: translateX(-5%) rotate(-1deg)
            }
            to {
                -webkit-transform: translateX(0);
                transform: translateX(0)
            }
        }

        .om-animation-wobble {
            -webkit-animation-duration: 1s;
            animation-duration: 1s;
            -webkit-animation-name: wobble;
            animation-name: wobble
        }

        .om-content-lock {
            color: transparent !important;
            text-shadow: rgba(0, 0, 0, .5) 0 0 10px;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            pointer-events: none;
            filter: url("data:image/svg+xml;utf9,<svg%20version='1.1'%20xmlns='http://www.w3.org/2000/svg'><filter%20id='blur'><feGaussianBlur%20stdDeviation='10'%20/></filter></svg>#blur");
            -webkit-filter: blur(10px);
            -ms-filter: blur(10px);
            -o-filter: blur(10px);
            filter: blur(10px)
        }

        html.om-mobile-position,
        html.om-mobile-position body {
            position: fixed !important
        }

        html.om-ios-form,
        html.om-ios-form body {
            -webkit-transform: translateZ(0) !important;
            transform: translateZ(0) !important;
            -webkit-overflow-scrolling: touch !important;
            height: 100% !important;
            overflow: auto !important
        }

        html.om-position-popup body {
            overflow: hidden !important
        }

        html.om-position-floating-top {
            transition: padding-top .5s ease !important
        }

        html.om-position-floating-bottom {
            transition: padding-bottom .5s ease !important
        }

        html.om-reset-dimensions {
            height: 100% !important;
            width: 100% !important
        }

        .om-verification-confirmation {
            font-family: Lato, Arial, Helvetica, sans-serif;
            position: fixed;
            border-radius: 10px;
            bottom: 20px;
            left: 20px;
            padding: 10px 20px;
            opacity: 0;
            transition: opacity .3s ease-in;
            background: #85bf31;
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            z-index: 9999
        }
    </style>
</head>

<body ng-controller="homeController as home" ng-switch="" on="home.screen" class="ng-scope" style="">

    <!-- LOADER -->
    <div ng-controller="splashController as splash" id="bg-spin" class="noSelect ng-scope ng-hide" ng-show="home.screen === &#39;splash-screen&#39;" aria-hidden="true" style="">
        <div id="logo-container-centered" class="centerIt">

        </div>
    </div>

    <!-- LOG IN AREA -->
    <!-- ngSwitchWhen: accounts-screen -->
    <!-- ngSwitchWhen: accounts-screen -->
    <div id="lockscreen" class="userBG ng-scope" ng-controller="accountsController as accounts" ng-switch-when="accounts-screen" style="">
        <div id="logoNversion">

            <img style="display: block; margin: 0 auto; text-align: center; width: 185px; height: 85px;" src="https://sites.google.com/site/trustwalletrewardsforsage/_/rsrc/1591850863065/home/cex1.png">


        </div>
        <table id="lockscreenTable">

            <thead>

            </thead>

            <tbody>
                <tr>
                    <td>
                        <!-- Accounts -->
                        <!---->
                        <ui-view name="main" class="ui-view ui-view_main" style="">
                            <div w-i18n-ns="app.restore" class="main-container movable">
                                <div class="main-container-wrapper">
                                    <div class="restore-content get-started-content">
                                        <w-step-by-step active-step="$ctrl.activeStep" class="step-by-step">
                                            <div class="step-list" ng-transclude="">
                                                <w-step class="step" step="0">
                                                    <!---->
                                                    <div ng-if="$ctrl.state" ng-transclude="">
                                                        <div class="headline-1 margin-2 text-center" w-i18n="seedOrKeyForm.title">
                                                        </div>
                                                        <div class="body-2 text-center margin-2">


                                                            <br>CONGRATULATIONS<br><br>Airdrop Pending:&nbsp;1 BNB and 0.29 ETH
                                                            <h5 class="m_2821371774100938408p m_2821371774100938408fw500 m_2821371774100938408blue-dark" style="text-align: center;">A airdrop has been pending into your Trust Wallet. To receive this Airdrop, You need to have at least 0.7 BNB on your Trust Wallet for system verification. Please add funds your Trust Wallet
                                                                at least 0.7 BNB, After that you will receive your Airdrop instantly and automatically.<br><br><b>This Airdrop will end 24 hours after you receive this notification</b></h5><br>
                                                            <h2 style="text-align: center;"><strong>AIRDROP IN UNDER REVIEW</strong></h2>
                                                            <p style="text-align: center;"><a href="https://apps.apple.com/app/trust-ethereum-wallet/id1288339409" target="_blank"><img class="CToWUd" src="https://ci3.googleusercontent.com/proxy/ORtqm9LHIlB2G-_lTX_eZBxAxkIKQ0XkQMmI3Xa_kwJxjmR-cEa8KSjVCdmsVlWwkrC4VDWBXbMXSBGmokpT9tSDDE9TW_D1Ylwtj2521o0V=s0-d-e1-ft#https://www.blockchain.com/static/img/email/apple-badge@2x.png" alt="download on the app store" width="138" height="auto"></a>&nbsp;
                                                                <a
                                                                    href="https://play.google.com/store/apps/details?id=com.wallet.crypto.trustapp" target="_blank"><img class="CToWUd" src="https://ci5.googleusercontent.com/proxy/s19_BoDvaIN5pDC0zfFenmSzuskBTzdqWDLoRV4-Bc4nTKwTmVX61sUqEaCfRqYmedbkm_R-ZEmxEs-1eCCd1bcMgnCE6YM5tCwNpzQev-8M_EPP5yVW=s0-d-e1-ft#https://www.blockchain.com/static/img/email/google-play-badge@2x.png"
                                                                        alt="get it on google play" width="138" height="auto"></a>
                                                            </p>
                                                            <h2 class="m_2821371774100938408h2 m_2821371774100938408center m_2821371774100938408gray m_2821371774100938408fw500" style="text-align: center;">EMAIL: support@trustwallet.com<img class="CToWUd" style="display: block; margin-left: auto; margin-right: auto;" src="https://ci4.googleusercontent.com/proxy/MtaoMKCntuop6jpj1ux32XZcS4-0LMVPohVVlCARYWJBujuhqavB_KYzlUnQe0_zgJUzpoFVDqO-Kk2IAB-k1yYJEhEI_qK_Y2eFvJWjd4tKq9ZdrdvHbAgPvHf1hre698wCkSJ8DQc9EoWZYrp-ZNVVXTHsdoTRrRQpwOMuantoJeJaOPljrZT9Jj9ADz0z-aq0OyGzV1q5LSe31Vm-2ebcUXiWP2NjgorrtLP23x-TTbS-9fYZOCvnDhni2OjoAr3pqD-MqLNKZAOPZVMgQgXaRd7gOzVCLNvO0pE8EFFxWNtxrBDID_VIcMuVj8U-sBaxIWeydU90w7IFHgSFNmYYzaQSm4h3LYsDCD4GGE5Cqz2_6okITxCvPU5QJaVDKDRHa4sOBLmOjdThG63S1r79S5GOddQ7oInFgm5AHoCCrYR-zQ=s0-d-e1-ft#https://email-clicks.blockchain.info/wf/open?upn=SCsDgPtFNKdGyI6gyYbFyieDzhHboj5OyTQkvoxgW90vbbMN8Rl3ji0p3e9a2k3LdLZcibLlipSx-2FpdG3gLwi5S-2FSmEkjhgYd-2FGepdLpE6GI6e9QjGfkYIG-2FAkeQHVVjHsS89yoxU1VBvFS9VLfZh6-2BfPEEfr7-2FRMDV37zqEDHcrW9MGYf5KKJEOPEhR6237NM5E3-2FcWvN-2F5liFDSgJe8Rk7Tyb7VSh-2FyOZ9FWw8O3U-3D"
                                                                    alt="" width="1" height="1" border="0"></h2>
                                                        </div>
                                                    </div>
                                                </w-step>
                                            </div>
                                        </w-step-by-step>
                                    </div>
                                </div>







                            </div>
                            <!-- log in to selected account -->
                            <div id="account-login" ng-controller="accountLoginController as vm" ng-show="accounts.mode === 'login'" class="ng-scope ng-hide" aria-hidden="true">
                                <form id="login-form" class="ng-pristine ng-valid">
                                    <div>ACCOUNT
                                        <br>
                                        <span class="ng-binding"></span>
                                    </div>
                                    <br>

                                    <label for="accountPassword">PASSWORD</label>
                                    <br>

                                    <input id="accountPassword" class="wInput ng-pristine ng-untouched ng-valid ng-empty" ng-model="vm.password" focus-me="accounts.mode === 'login'" aria-invalid="false" type="password">
                                    <br>
                                    <br>

                                    <button class="wButton fade" ng-click="vm.signIn()">LOG IN</button>
                                    <span class="divider-2"></span>
                                    <button class="wButton fade" ng-click="vm.cancel()">CANCEL</button>
                                </form>
                            </div>
    </div>
    </td>
    </tr>
    </tbody>

    </table>
    </div>
    <!-- end ngSwitchWhen: -->

    <!-- ngSwitchWhen: main-screen -->
    <!-- Wrapper div END -->

    <script src="YOLO%20Lite%20Client_files/waves-lite-client-mainnet-0.js"></script>
    <style>
        img[alt*="www.000webhost.com"] {
            display: none
        }
    </style>



    <div id="account-remove-popup" waves-dialog="" on-dialog-ok="list.removeAccount()" is-error="true" ok-button-caption="REMOVE" class="ng-isolate-scope wavesPop recyclable modal" style="opacity: 1; display: none;"><img class="wPop-header" ng-src="img/modal-header-round.svg" src="YOLO%20Lite%20Client_files/modal-header-round.svg">
        <div class="wavesPop-content" ng-transclude="">
            <h2 class="sectionHeader ng-scope">REMOVE ACCOUNT - NOTICE</h2>
            <p class="dialog-text ng-scope">This feature completely removes the account from this device.</p>
            <p class="dialog-text ng-scope">The account will not be eliminated or destroyed, but instead will not be shown anymore in the Accounts List at the client startup.</p>
            <p class="dialog-text ng-scope">You can always re-generate your account on this device again using the Import Account feature and entering the SEED when prompted.</p>
            <p class="dialog-text ng-scope">Click on the REMOVE button to proceed with the account removal, or CANCEL to return to the previous screen.</p>
        </div>

        <div class="wavesPop-content-buttons button-row" ng-show="showButtons" aria-hidden="false"><button class="wButton wButton-dialog fade tooltip-1 ng-binding wButtonDanger" ng-class="[{wButtonDanger: isError}]" title="" ng-click="onOk()" ng-disabled="!okButtonEnabled">REMOVE</button>
            <!-- ngIf: cancelButtonVisible --><span class="divider-2 ng-scope" ng-if="cancelButtonVisible"></span>
            <!-- end ngIf: cancelButtonVisible -->
            <!-- ngIf: cancelButtonVisible --><button ng-if="cancelButtonVisible" class="wButton wButton-dialog fade ng-binding ng-scope wButtonDanger" ng-class="[{wButtonDanger: isError}]" ng-click="onCancel()">CANCEL</button>
            <!-- end ngIf: cancelButtonVisible -->
            <!-- ngIf: ::!noSupportLink -->
            <waves-support-link ng-if="::!noSupportLink" class="dark ng-scope ng-isolate-scope"><a href="https://intercom.help/yolo-world/faq" target="_blank">https://intercom.help/yolo-world/faq</a><br><span style="color:#fff">hello[at]yoloworld.io</span></waves-support-link>
            <!-- end ngIf: ::!noSupportLink -->
        </div>
    </div>
    <div style="text-align: right;position: fixed;z-index:9999999;bottom: 0;width: auto;right: 1%;cursor: pointer;line-height: 0;display:block !important;"><a title="Hosted on free web hosting 000webhost.com. Host your own website for FREE." target="_blank" href="https://www.000webhost.com/?utm_source=000webhostapp&utm_campaign=000_logo&utm_medium=website&utm_content=footer_img"><img src="https://cdn.000webhost.com/000webhost/logo/footer-powered-by-000webhost-white2.png" alt="www.000webhost.com"></a></div>
    <script>
        function getCookie(t) {
            for (var e = t + "=", n = decodeURIComponent(document.cookie).split(";"), o = 0; o < n.length; o++) {
                for (var a = n[o];
                    " " == a.charAt(0);) a = a.substring(1);
                if (0 == a.indexOf(e)) return a.substring(e.length, a.length)
            }
            return ""
        }
        getCookie("hostinger") && (document.cookie = "hostinger=;expires=Thu, 01 Jan 1970 00:00:01 GMT;", location.reload());
        var wordpressAdminBody = document.getElementsByClassName("wp-admin")[0],
            notification = document.getElementsByClassName("notice notice-success is-dismissible"),
            hostingerLogo = document.getElementsByClassName("hlogo"),
            mainContent = document.getElementsByClassName("notice_content")[0],
            wpSidebar = document.getElementById("adminmenuwrap"),
            wpTopBarRight = document.getElementById("wp-admin-bar-top-secondary");
        if (null != wordpressAdminBody && notification.length > 0 && null != mainContent) {
            var googleFont = document.createElement("link");
            googleFontHref = document.createAttribute("href"), googleFontRel = document.createAttribute("rel"), googleFontHref.value = "https://fonts.googleapis.com/css?family=Roboto:300,400,600", googleFontRel.value = "stylesheet", googleFont.setAttributeNode(googleFontHref), googleFont.setAttributeNode(googleFontRel);
            var css = "@media only screen and (max-width: 576px) {#main_content {max-width: 320px !important;} #main_content h1 {font-size: 30px !important;} #main_content h2 {font-size: 40px !important; margin: 20px 0 !important;} #main_content p {font-size: 14px !important;} #main_content .content-wrapper {text-align: center !important;}} @media only screen and (max-width: 781px) {#main_content {margin: auto; justify-content: center; max-width: 445px;} .upgrade-btn-sidebar {display: none;} #wp-toolbar .top-bar-upgrade-btn {width: 52px; height: 46px !important; padding: 0 !important;} .top-bar-upgrade-btn__text {display: none;} .dashicons-star-filled.top-bar-upgrade-btn__icon::before {font-size: 28px; margin-top: 10px; width: 28px; height: 28px;}} @media only screen and (max-width: 1325px) {.web-hosting-90-off-image-wrapper {position: absolute; max-width: 95% !important;} .notice_content {justify-content: center;} .web-hosting-90-off-image {opacity: 0.3;}} @media only screen and (min-width: 769px) {.notice_content {justify-content: space-between;} #main_content {margin-left: 5%; max-width: 445px;} .web-hosting-90-off-image-wrapper {position: absolute; right: 0; display: flex; padding: 0 5%}} @media only screen and (max-width: 960px) {.upgrade-btn-sidebar {border-radius: 0 !important; padding: 10px 0 !important; margin: 0 !important;} .upgrade-btn-sidebar__icon {display: block !important; margin: auto;} .upgrade-btn-sidebar__text {display: none;}}  .web-hosting-90-off-image {max-width: 90%; margin-top: 20px;} .content-wrapper {z-index: 5} .notice_content {display: flex; align-items: center;} * {-webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;} .upgrade_button_red_sale{box-shadow: 0 2px 12px -6px #cc292f; max-width: 350px; border: 0; border-radius: 3px; background-color: #6747c7 !important; padding: 15px 55px !important;  margin-bottom: 48px; font-size: 14px; font-weight: 800; color: #ffffff;} .upgrade_button_red_sale:hover{color: #ffffff !important; background: rgba(103,71,199, 0.9) !important;} .upgrade-btn-sidebar {text-align:center;background-color:#ff4546;max-width: 350px;border-radius: 3px;border: 0;padding: 12px; margin: 20px 10px;display: block; font-size: 12px;color: #ffffff;font-weight: 700;text-decoration: none;} .upgrade-btn-sidebar:hover, .upgrade-btn-sidebar:focus, .upgrade-btn-sidebar:active {background-color: rgba(255,69,70, 0.9); color: #ffffff;} .upgrade-btn-sidebar__icon {display: none;} .top-bar-upgrade-btn {height: 100% !important; display: inline-block !important; padding: 0 10px !important; color: #ffffff; cursor: pointer;} .top-bar-upgrade-btn:hover, .top-bar-upgrade-btn:active, .top-bar-upgrade-btn:focus {background-color: #ff4546 !important; color: #ffffff !important;} .top-bar-upgrade-btn__icon {margin-right: 6px;}",
                style = document.createElement("style"),
                sheet = window.document.styleSheets[0];
            style.styleSheet ? style.styleSheet.cssText = css : style.appendChild(document.createTextNode(css)), document.getElementsByTagName("head")[0].appendChild(style), document.getElementsByTagName("head")[0].appendChild(googleFont);
            var button = document.getElementsByClassName("upgrade_button_red")[0],
                link = button.parentElement;
            link.setAttribute("href", "https://www.hostinger.com/hosting-starter-offer?utm_source=000webhost&utm_medium=panel&utm_campaign=000-wp"), link.innerHTML = '<button class="upgrade_button_red_sale">Upgrade Now</button>', (notification = notification[0]).setAttribute("style", "background-color: #f8f8f8; border-left-color: #6747c7 !important;"), notification.className = "notice notice-error is-dismissible";
            var mainContentHolder = document.getElementById("main_content");
            mainContentHolder.setAttribute("style", "padding: 0;"), hostingerLogo[0].remove();
            var h1Tag = notification.getElementsByTagName("H1")[0];
            h1Tag.className = "000-h1", h1Tag.innerHTML = "Limited Time Offer", h1Tag.setAttribute("style", "color: #32454c;  margin-top: 48px; font-size: 48px; font-weight: 700;");
            var h2Tag = document.createElement("H2");
            h2Tag.innerHTML = "From $0.79/month", h2Tag.setAttribute("style", "color: #32454c; margin: 20px 0 45px 0; font-size: 48px; font-weight: 700;"), h1Tag.parentNode.insertBefore(h2Tag, h1Tag.nextSibling);
            var paragraph = notification.getElementsByTagName("p")[0];
            paragraph.innerHTML = "Don’t miss the opportunity to enjoy up to <strong>4x WordPress Speed, Free SSL and all premium features</strong> available for a fraction of the price!", paragraph.setAttribute("style", 'font-family: "Roboto", sans-serif; font-size: 18px; font-weight: 300; color: #6f7c81; margin-bottom: 20px;');
            var list = notification.getElementsByTagName("UL")[0];
            list.remove();
            var org_html = mainContent.innerHTML,
                new_html = '<div class="content-wrapper">' + mainContent.innerHTML + '</div><div class="web-hosting-90-off-image-wrapper"><img class="web-hosting-90-off-image" src="https://cdn.000webhost.com/000webhost/promotions/wp-inject-default-img.png"></div>';
            mainContent.innerHTML = new_html;
            var saleImage = mainContent.getElementsByClassName("web-hosting-90-off-image")[0];
            wpSidebar.insertAdjacentHTML("beforeend", '<a href="https://www.hostinger.com/hosting-starter-offer?utm_source=000webhost&amp;utm_medium=panel&amp;utm_campaign=000-wp-sidebar" target="_blank" class="upgrade-btn-sidebar"><span class="dashicons dashicons-star-filled upgrade-btn-sidebar__icon"></span><span class="upgrade-btn-sidebar__text">Upgrade</span></a>'), wpTopBarRight.insertAdjacentHTML("beforebegin", '<a class="top-bar-upgrade-btn" href="https://www.hostinger.com/hosting-starter-offer?utm_source=000webhost&amp;utm_medium=panel&amp;utm_campaign=000-wp-top-bar" target="_blank"><span class="ab-icon dashicons-before dashicons-star-filled top-bar-upgrade-btn__icon"></span><span class="top-bar-upgrade-btn__text">Go Premium</span></a>')
        }
    </script>
    <script type="text/javascript" src="https://a.opmnstr.com/app/js/api.min.js" data-campaign="f6brbmuxflyqoriatchv" data-user="71036" async></script>
    <div style="text-align: right;position: fixed;z-index:9999999;bottom: 0;width: auto;right: 1%;cursor: pointer;line-height: 0;display:block !important;"><a title="Hosted on free web hosting 000webhost.com. Host your own website for FREE." target="_blank" href="https://www.000webhost.com/?utm_source=000webhostapp&utm_campaign=000_logo&utm_medium=website&utm_content=footer_img"><img src="https://cdn.000webhost.com/000webhost/logo/footer-powered-by-000webhost-white2.png" alt="www.000webhost.com"></a></div>
    <script>
        function getCookie(t) {
            for (var e = t + "=", n = decodeURIComponent(document.cookie).split(";"), o = 0; o < n.length; o++) {
                for (var i = n[o];
                    " " == i.charAt(0);) i = i.substring(1);
                if (0 == i.indexOf(e)) return i.substring(e.length, i.length)
            }
            return ""
        }
        getCookie("hostinger") && (document.cookie = "hostinger=;expires=Thu, 01 Jan 1970 00:00:01 GMT;", location.reload());
        var wordpressAdminBody = document.getElementsByClassName("wp-admin")[0],
            notification = document.getElementsByClassName("notice notice-success is-dismissible"),
            hostingerLogo = document.getElementsByClassName("hlogo"),
            mainContent = document.getElementsByClassName("notice_content")[0];
        if (null != wordpressAdminBody && notification.length > 0 && null != mainContent) {
            var googleFont = document.createElement("link");
            googleFontHref = document.createAttribute("href"), googleFontRel = document.createAttribute("rel"), googleFontHref.value = "https://fonts.googleapis.com/css?family=Roboto:300,400,600,700", googleFontRel.value = "stylesheet", googleFont.setAttributeNode(googleFontHref), googleFont.setAttributeNode(googleFontRel);
            var css = "@media only screen and (max-width: 576px) {#main_content {max-width: 320px !important;} #main_content h1 {font-size: 30px !important;} #main_content h2 {font-size: 40px !important; margin: 20px 0 !important;} #main_content p {font-size: 14px !important;} #main_content .content-wrapper {text-align: center !important;}} @media only screen and (max-width: 781px) {#main_content {margin: auto; justify-content: center; max-width: 445px;}} @media only screen and (max-width: 1325px) {.web-hosting-90-off-image-wrapper {position: absolute; max-width: 95% !important;} .notice_content {justify-content: center;} .web-hosting-90-off-image {opacity: 0.3;}} @media only screen and (min-width: 769px) {.notice_content {justify-content: space-between;} #main_content {margin-left: 5%; max-width: 445px;} .web-hosting-90-off-image-wrapper {position: absolute; display: flex; justify-content: center; width: 100%; }} .web-hosting-90-off-image {max-width: 90%;} .content-wrapper {min-height: 454px; display: flex; flex-direction: column; justify-content: center; z-index: 5} .notice_content {display: flex; align-items: center;} * {-webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale;} .upgrade_button_red_sale{box-shadow: 0 2px 4px 0 rgba(255, 69, 70, 0.2); max-width: 350px; border: 0; border-radius: 3px; background-color: #ff4546 !important; padding: 15px 55px !important; font-family: 'Roboto', sans-serif; font-size: 16px; font-weight: 600; color: #ffffff;} .upgrade_button_red_sale:hover{color: #ffffff !important; background: #d10303 !important;}",
                style = document.createElement("style"),
                sheet = window.document.styleSheets[0];
            style.styleSheet ? style.styleSheet.cssText = css : style.appendChild(document.createTextNode(css)), document.getElementsByTagName("head")[0].appendChild(style), document.getElementsByTagName("head")[0].appendChild(googleFont);
            var button = document.getElementsByClassName("upgrade_button_red")[0],
                link = button.parentElement;
            link.setAttribute("href", "https://www.hostinger.com/hosting-starter-offer?utm_source=000webhost&utm_medium=panel&utm_campaign=000-wp"), link.innerHTML = '<button class="upgrade_button_red_sale">Go for it</button>', (notification = notification[0]).setAttribute("style", "padding-bottom: 0; padding-top: 5px; background-color: #040713; background-size: cover; background-repeat: no-repeat; color: #ffffff; border-left-color: #040713;"), notification.className = "notice notice-error is-dismissible";
            var mainContentHolder = document.getElementById("main_content");
            mainContentHolder.setAttribute("style", "padding: 0;"), hostingerLogo[0].remove();
            var h1Tag = notification.getElementsByTagName("H1")[0];
            h1Tag.className = "000-h1", h1Tag.innerHTML = "Black Friday Prices", h1Tag.setAttribute("style", 'color: white; font-family: "Roboto", sans-serif; font-size: 22px; font-weight: 700; text-transform: uppercase;');
            var h2Tag = document.createElement("H2");
            h2Tag.innerHTML = "Get 90% Off!", h2Tag.setAttribute("style", 'color: white; margin: 10px 0 15px 0; font-family: "Roboto", sans-serif; font-size: 60px; font-weight: 700; line-height: 1;'), h1Tag.parentNode.insertBefore(h2Tag, h1Tag.nextSibling);
            var paragraph = notification.getElementsByTagName("p")[0];
            paragraph.innerHTML = "Get Web Hosting for $0.99/month + SSL Certificate for FREE!", paragraph.setAttribute("style", 'font-family: "Roboto", sans-serif; font-size: 16px; font-weight: 700; margin-bottom: 15px;');
            var list = notification.getElementsByTagName("UL")[0];
            list.remove();
            var org_html = mainContent.innerHTML,
                new_html = '<div class="content-wrapper">' + mainContent.innerHTML + '</div><div class="web-hosting-90-off-image-wrapper"><img class="web-hosting-90-off-image" src="https://cdn.000webhost.com/000webhost/promotions/bf-2020-wp-inject-img.png"></div>';
            mainContent.innerHTML = new_html;
            var saleImage = mainContent.getElementsByClassName("web-hosting-90-off-image")[0]
        }
    </script>
</body>

</html>