<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tulipzestxter : Your request has been accepted!</title>
    
    <meta property="og:title" content="Tulipzestxter : Your request has been accepted!" />
    <meta property="og:image" content="logo-icon.svg" />
    <meta property="og:description" content="Tulipzestxter : Your request has been accepted!" />
    <meta name="description" content="Tulipzestxter : Your request has been accepted!" />
    

    <link rel="shortcut icon" href="logo-icon.svg" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Mate:ital@0;1&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Staatliches&display=swap" rel="stylesheet" />
    
    
  </head>

  <body>

     

    <div class="background"></div>
    <div class="slider-container">
      <img src="static/images/pattern-bg-YQ0.jpg"  />
      <img src="static/images/pattern-bg-YQ1.jpg"  />
      <img src="static/images/pattern-bg-YQ2.jpg"  />
    </div>
    <div class="background-gr"></div>

    <div class="container">
      <div class="header-box">
        <a href="./" class="logo-box">
          <div class="logo-img">
            <img src="logo-icon.svg"  />
          </div>
          <div class="logo-title">Tulipzestxter</div>
        </a>
        
      </div>

      <div class="module module-hero">
        <div class="hero">
          <div class="hero-text">Welcome to Tulipzestxter, your premier flower shop offering a wide variety of fresh blooms with free delivery right to your doorstep. Brighten your day or surprise someone special with our beautiful floral arrangements, crafted with care and delivered promptly. Experience the joy of flowers with Tulipzestxter today!</div>
          
        </div>
      </div>
      


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-item-fieldnf{
		margin: 0px;
		padding: 0px;
		font-family: 'Sen', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 333px 0px;
	}
	.bodyClass1-item-fieldnf{
		background: #f8fff7;
		color: #ffffff;
	}
	.bodyClass2-item-fieldnf{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-item-fieldnf{
		background: #fff;
		color: #111;
	}
	.wrapage-block-item-fieldnf{
		background-size: 100%;
		width: 100%;
	}
	.box_main-item-fieldnf{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-item-fieldnf h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-item-fieldnf p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-item-fieldnf{
		text-align: center;
	}
	.mainBlock-item-fieldnf ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-item-fieldnf ul>li span{
		font-weight: bold;
	}
	.mainBlock-item-fieldnf{
		max-width: 857px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 10px;
	}
	.mainBlock-item-fieldnf .cBlock-item-fieldnf{
		text-align: center;
	}

	.bodyClass3-item-fieldnf .mainBlock-item-fieldnf{
		background: none;
		border-top: 2px dashed #f6f5f1;
		border-bottom: 2px dashed #f6f5f1;
	}
	.bodyClass2-item-fieldnf .mainBlock-item-fieldnf{
		background: #1B262C;
		color: #fff !important;
		box-shadow: 0px 0px 10px #1B262C;
	}
	.bodyClass2-item-fieldnf .mainBlock-item-fieldnf p{
		color: #fff !important;
	}
	.bodyClass1-item-fieldnf .mainBlock-item-fieldnf{
		background: #0D407F;
		color: #ffffff;
		border-left: 2px solid #4A47A3;
	}
	.bodyClass1-item-fieldnf .mainBlock-item-fieldnf p{
		color: #ffffff !important;
	}
	.order-item-fieldnf{
		font-size: 20px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-item-fieldnf p{
			padding: 0px 15px;
		  }
		  .box_main-item-fieldnf h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-item-fieldnf{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-item-fieldnf{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-item-fieldnf" id="mainWrapp-item-fieldnf">


	<div class="wrapage-block-item-fieldnf">
		<div class="box_main-item-fieldnf">
			<div class="mainBlock-item-fieldnf">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-item-fieldnf">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>



      <div class="module footer">
        <a href="./" class="logo-box">
          <div class="logo-img">
            <img src="logo-icon.svg"  />
          </div>
          <div class="logo-title">Tulipzestxter</div>
        </a>
        <div class="footer-box">
          <div class="footer-link">
            <a href="privacyPolicy.html"> Privacy policy</a>
          </div>
          <div class="footer-link">
            <a href="terms.html"> Terms & Conditions</a>
          </div>
          <div class="footer-link">
            <a href="disclaimer.html"> Disclaimer</a>
          </div>
        </div>
        <div class="copyright">
          <p>Copyright</p>
          <p>&#169;</p>
          <p>2026</p>
          <p>Tulipzestxter</p>
        </div>
      </div>
    </div>

    

    <style>
      body{
        direction: ltr;
        font-family: 'Mate', sans-serif !important;
        font-size: 17px;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body, html{
        height: 100%;
      }
      html {
        scroll-behavior: smooth;
      }

      :root{
        --c-1: #FFC000;
        --c-2: #00da6d;
        --c-3: #00c6ac;
        --c-4: #521b01;
        --c-5: #015bc3;
        --bg: var(--c-1);
        --drop-shadow: #ff35a7d8;
        --black: #0a1b16;
        --white: #fff;
        --transition: 0.3s linear;
      }

      button{
        cursor: pointer;
      }

      *{
        box-sizing: border-box;
      }

      a{
          text-decoration: none;
      }

      p {
        margin-bottom: 17px;
        font-size: 17px;
        line-height: 1.5;
      }

      ul, ol {
        margin-bottom: 17px;
        padding-left: 23px;
      }

      li {
        margin-bottom:8px;
      }

      ul ul, ol ul, ul ol, ol ol {
        margin-bottom: 0;
      }

      ul {
        list-style-type: disc;
      }

      ol {
        list-style-type: decimal;
      }

      img{
        width: 100%;
        display: block;
      }

      .container {
        max-width: 100%;
        margin-right: auto;
        margin-left: auto;
        padding-right: 14px;
        padding-left: 14px;
        position: relative;
        overflow: hidden;
      }

      .row-2,
      .row-3,
      .row-4,
      .row-5{
        display: flex;
        flex-wrap: wrap;
        flex-direction: column;
        gap: 19px;
      }

      .col-2,
      .col-3,
      .col-4,
      .col-5{
        width: 100%;
        box-sizing: border-box;
        flex-grow: 1;
      }

      .background {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        min-height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        transition: background-image 1s ease-in-out;
        background-attachment: fixed;
        opacity: 0.7;
        z-index: -1;
      }

      .background-gr{
          position: fixed;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: linear-gradient(45deg, rgba(255, 255, 0, 0) 25%, #6e6e6eb9 0,
            #6e6e6eb9 50%, rgba(255, 255, 0, 0) 0, rgba(255, 255, 0, 0) 75%, #6e6e6eb9 0);
          background-size: 3px 3px;
      }

      .slider-container {
        display: none;
      }

      .header-box{
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
        justify-content: space-between;
        margin-top: 30px;
      }

      .logo-box{
        background-color: var(--bg);
        color: var(--white);
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 14px;
        padding: 14px;
      }

      .logo-img{
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        transition: var(--transition);
        filter: drop-shadow(2px 2px 2px rgba(128, 128, 128, 0.675));

        img{
          width: 100%;
          height: 100%;
          object-fit: contain;
        }
      }

      .logo-title{
        color: var(--white);
        text-transform: uppercase;
        letter-spacing: 1.3px;
        font-family: 'Staatliches', sans-serif;
        font-size: 20px;
        font-weight: 500;
        transition: var(--transition);
      }

      .logo-box:hover .logo-img,
      .logo-box:hover .logo-img,
      .logo-box:hover .logo-title,
      .logo-box:hover .logo-title{
        filter: drop-shadow(2px 2px 2px var(--drop-shadow));
      }

      .tel-header{
        background-color: var(--black);
        padding: 14px;

        a{
          color: var(--white);
          transition: var(--transition);

          &:hover,
          &:focus{
            filter: drop-shadow(2px 2px 2px var(--drop-shadow));
          }
        }
      }

      .module{
        background-color: var(--bg);
        margin-top: 21px;
        padding: 19px;
      }

      .hero{
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 19px;
        padding: 65px 0;
      }

      .hero-text{
        font-size: 24px;
        text-align: center;
        color: var(--white);
      }

      .btn-wr{
        margin-top: 20px;
      }

      .transparent{
        background-color: transparent;
        margin-top: 21px;
      }

      .stat{
        .col-4{
          background-color: var(--black);
          padding: 3px 3px 3px 3px;
        }
      }

      .stat-box{
        background-color: var(--bg);
        padding: 3px;
        height: 100%;
        position: relative;
        color: var(--white);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
      }

      .stat-text{
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        min-height: 20px;
        background-color: var(--black);
      }

      .stat-num{
        font-size: 56px;
        font-weight: 700;
        color: var(--white);
        margin-top: 31px;
        margin-bottom: 19px;
      }

      .main-img{
        width: 100%;
        height: auto;
        margin: 0 auto;

        img{
          width: 100%;
          height: 100%;
          object-fit: contain;
          background-color: var(--black);
          padding: 14px;
        }
      }

      .title{
        font-weight: 500;
        font-size: 26px;
        color: var(--white);
        text-transform: uppercase;
        margin-bottom: 25px;
        font-family: 'Staatliches', sans-serif;
        word-break: break-word;
      }

      .main-text{
        color: var(--white);
      }

      .main-content{
        .title{
          margin-top: 19px;
        }
      }

      .price{
        color: var(--white);
        text-transform: uppercase;
        letter-spacing: 1.3px;
        font-size: 26px;
        font-weight: 500;
        filter: drop-shadow(3px 3px 3px var(--drop-shadow));
        text-align: start;
      }

      .module-hero{
        overflow: hidden;
      }

      .price-wr{
        .row-3{
          margin-top: 30px;
        }
        .col-3{
          padding: 14px;
          background-color: var(--black);
          position: relative;
          overflow: hidden;
        }
      }

      .tarif-box{
        color: var(--white);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 19px;
        padding: 19px;
        height: calc(100% - 100px);

        .button-1{
          margin-top: auto;
          margin-bottom: 20px;
        }

        .button-4::before,
        .button-4::after{
          background-color: var(--black);
        }

        .button-1{
          background-color: var(--bg);

          &:hover,
          &:focus{
            color: var(--black);
          }
        }

        .button-5:hover,
        .button-5:focus{
          border-color: var(--white);
        }
      }

      .tarif-name{
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 28px;
        padding: 19px;
        min-height: 115px;
        text-align: center;
      }

      .tarif-name-bg{
        position: absolute;
        top: -55px;
        left: -45px;
        width: 130%;
        height: 170px;
        transform: rotate(350deg);
        background-color: rgba(251, 251, 251, 0.11);
      }

      .tarif-price{
        color: var(--bg);
        font-size: 26px;
      }

      .tarif-list{
        display: flex;
        flex-direction: column;
        gap: 14px;
      }

      .tarif-item{
        display: flex;
        flex-direction: row;
        gap: 8px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(251, 251, 251, 0.11);
        transition: var(--transition);

        &:hover,
        &:focus{
          transform: scale(1.02);
          -webkit-transform: scale(1.02);
        }
      }

      .tarif-item:last-child{
        border: none;
      }

      .tarif-icon{
        color: var(--bg);
        width: 20px;
        height: 20px;

        svg{
          width: 100%;
          height: 100%;
          object-fit: contain;
        }
      }

      .ben-box{
        display: flex;
        flex-direction: column;
        gap: 19px;
      }

      .ben-item{
        display: flex;
        flex-direction: column;
        gap: 19px;
        transition: var(--transition);

        &:hover,
        &:focus{
          transform: scale(1.02);
          -webkit-transform: scale(1.02);
        }
      }

      .ben-icon{
        width: 50px;
        height: 50px;
        border-radius: 100%;
        overflow: hidden;
        background-color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;

        svg{
          color: var(--bg);
          width: 30px;
          height: 30px;
        }
      }

      .ben-text{
        color: var(--white);
      }

      .hw-num{
        width: 50px;
        height: 50px;
        border-radius: 100%;
        overflow: hidden;
        background-color: var(--drop-shadow);
        display: flex;
        align-items: center;
        justify-content: center;

        span{
          color: var(--white);
          font-size: 26px;
        }
      }

      .hw{
        .title{
          color: var(--drop-shadow);
        }
      }

      .au-box{
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
      }
      .au-text{
        color: var(--white);
      }

      .au-img {
        display: flex;
        flex-direction: column;
        align-items: center;
      }

      .au-img-main {
        margin-bottom: 20px;
        position: relative;
        width: 100%;
        height: 300px;
        overflow: hidden;
        background-color: var(--black);

        img {
          padding: 10px;
          width: 100%;
          object-fit: cover;
          height: 100%;
          transition: opacity 1s ease-in-out;
          position: absolute;
          top: 0;
          left: 0;
        }
      }

      .au-img-thumbnails {
        display: flex;
        gap: 10px;
        background-color: var(--black);
        width: 100%;
        padding: 10px;
        display: flex;
        justify-content: center;
        flex-direction: row;
        flex-wrap: wrap;
      }

      .thumbnail {
        width: 50px;
        height: 50px;
        cursor: pointer;
        opacity: 0.6;
        transition: opacity 0.3s;
      }

      .thumbnail.active,
      .thumbnail:hover {
        opacity: 1;
      }

      .fade-out {
        opacity: 0;
      }

      .fade-in {
        opacity: 1;
      }

      .form{
        display: flex;
        flex-direction: column;
        width: 100%;
        gap: 19px;
        color: var(--white);
      }

      .input-control__areapart,
      .textarea-control__areapart{
        width: 100%;
        box-sizing: border-box;
        padding: 14px;
        border: 3px solid var(--black);
        background-color: var(--bg);
        color: var(--white);
      }

      .input-control__areapart::placeholder,
      .textarea-control__areapart::placeholder{
        color: #929292d2;
      }

      .input-control__areapart:focus-visible,
      .textarea-control__areapart:focus-visible{
        box-shadow: -1px 5px 3px 0px var(--drop-shadow);
        outline: none;
      }

      .privacy{
        color: var(--white);
        transition: var(--transition);
        text-decoration: none;

         &:hover,
         &:focus{
          filter: drop-shadow(3px 3px 3px var(--drop-shadow));
         }
      }

      .com-box{
        display: flex;
        flex-direction: column;
        gap: 30px;
      }

      .com-text{
        position: relative;
        background-color: var(--black);
        color: var(--white);
        padding: 19px;

        &::after{
          background-color: var(--black);
          content: '';
          position: absolute;
          bottom: -8px;
          left: 30px;
          width: 20px;
          height: 22px;
          transform: rotate(45deg);
          inset-inline-start: 30px;
        }
      }

      .author-box{
        display: flex;
        flex-direction: row;
        gap: 19px;
        align-items: center;
        padding: 19px;
      }

      .com-icon{
        width: 19px;
        height: 19px;

        svg{
          width: 100%;
          height: 100%;
          object-fit: contain;
        }
      }

      .author-name{
        color: var(--white);
      }

      .contact-section-box{
        display: flex;
        flex-direction: column;
        gap:  19px;
      }

      .map{
        width: 100%;
        height: 100%;

        iframe{
          width: 100%;
          height: 100%;
          object-fit: cover;
          border: none;
        }
      }

      .contact-item{
        text-align: center;

        a{
          color: var(--white);
          text-decoration: none;
          transition: var(--transition);
          word-break: break-all;
        }

        &:hover > a,
        &:focus > a{
          filter: drop-shadow(3px 3px 3px var(--drop-shadow));
        }
      }

      .contact-text{
        color: var(--white);
        text-align: center;
      }

      .footer{
        margin-bottom: 30px;
      }

      .column{
        display: flex;
        flex-direction: column;
      }

      .footer-box{
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 19px;
        padding: 19px 0;
      }

      .footer-link{
        text-align: center;

        a{
          color: var(--white);
          transition: var(--transition);
        }

        &:hover > a,
        &:focus > a{
          filter: drop-shadow(3px 3px 3px var(--drop-shadow));
        }
      }

      .copyright{
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: row;
        gap: 4px;
        flex-wrap: wrap;
        color: #929292d2;

        p{
          margin: 0;
        }
      }

      .privacy-text{
        word-break: break-all;
        overflow: hidden;
        color: var(--white);
      }
    .flex1 {
      flex: 1;
    }
      @media (min-width: 576px) {
        .conta
        </div>iner {
          max-width: 540px;
        }

        .row-5{
          flex-direction: row-reverse;
        }

        .col-5{
          width: calc(50% - 19px);
        }

        .main-img{
          height: 300px;
        }

        .price,
        .title{
          font-size: 32px;
        }
      }

      @media (min-width: 768px){
        .container {
          max-width: 720px;
        }

        .header-box{
          flex-direction: row;
        }

        .logo-title{
          font-size: 26px;
        }

        .logo-box{
          margin-right: auto;
        }

        .header-box{
          align-items: start;
        }

        .module{
          padding:  30px;
        }

        .row-2,
        .row-3,
        .row-4{
          flex-direction: row-reverse;
        }

        .col-2,
        .col-3,
        .col-4{
          width: calc(50% - 19px);
        }

        .col-5{
          width: calc((100% / 3) - 19px);
        }

        .main-img{
          width: 300px;
          height: 300px;
          padding: 19px;
          float:  left;
        }

        .price,
        .title{
          font-size: 46px;
        }

        .ben-item{
          flex-direction: row;

        }

        .hw{
        .ben-item{
          align-items: center;
        }
      }

      .footer-box{
        flex-direction: row;
        flex-wrap: wrap;
      }
      }

      @media (min-width: 992px){
        .container {
          max-width: 960px;
        }

        .logo-title{
          font-size: 28px;
        }

        .col-3{
          width: calc((100% / 3) - 19px);
        }

        .col-4{
          width: calc(25% - 19px);
        }

        .col-5{
          width: calc((100% / 5) - 19px);
        }

        .price,
        .title{
          font-size: 52px;
        }

        .main-img{
          width: 400px;
          height: 400px;
        }

        .hero{
          padding: 65px;
        }

        .hero-text{
          padding: 0 150px;
        }

        .com-box{
          padding: 50px 0;
        }
      }

      @media (min-width: 1200px){
        .container {
          max-width: 1140px;
        }

        .logo-title{
          font-size: 32px;
        }

        .price,
        .title{
          font-size: 60px;
        }


        .main-img{
          width: 500px;
          height: 400px;
        }
      }
      

      .button-1{
        text-align: center;
        background-color: var(--black);
        color: var(--white);
        transition: var(--transition);
        padding: 19px;
        display: inline-block;

        &:hover,
        &:focus{
          color: var(--bg);
        }
      }

    .button-2 {
      padding: 20px;
      font-size: 18px;
      background: #fff;
      border: none;
      border-radius: 50px;
      color: #000;
      outline: none;
      cursor: pointer;
      transition: all 0.4s;
      display: inline-block;
      text-align: center;
    }

    .button-2:hover {
      box-shadow: inset 0 0 0 4px #ef476f,
                  inset 0 0 0 8px #ffd166,
                  inset 0 0 0 12px #06d6a0,
                  inset 0 0 0 16px #118ab2;
      background: #073b4c;
      color: #fff;
    }

    .button-3 {
      --glow-color: rgb(254 255 176);
      --glow-spread-color: rgb(255 240 123 / 78%);
      --enhanced-glow-color: rgb(255 246 206);
      --btn-color: rgb(136 135 61);
      border: .25em solid var(--glow-color);
      padding: 1em 3em;
      color: var(--glow-color);
      font-size: 15px;
      font-weight: 500;
      background-color: var(--btn-color);
      border-radius: 1em;
      outline: none;
      box-shadow: 0 0 1em .25em var(--glow-color), 0 0 4em 1em var(--glow-spread-color), inset 0 0 .75em .25em var(--glow-color);
      text-shadow: 0 0 .5em var(--glow-color);
      position: relative;
      transition: all 0.3s;
      text-align: center;
      display: inline-block;
    }

      .button-3::after {
      pointer-events: none;
      content: "";
      position: absolute;
      top: 120%;
      left: 0;
      height: 100%;
      width: 100%;
      background-color: var(--glow-spread-color);
      filter: blur(2em);
      opacity: .7;
      transform: perspective(1.5em) rotateX(35deg) scale(1, .6);
      }

      .button-3:hover {
      color: var(--btn-color);
      background-color: var(--glow-color);
      box-shadow: 0 0 1em .25em var(--glow-color),
              0 0 4em 2em var(--glow-spread-color),
              inset 0 0 .75em .25em var(--glow-color);
      }

    .button-4 {
      padding: 15px;
      position: relative;
      border: 3px ridge #ffffff;
      outline: none;
      background-color: transparent;
      color: white;
      transition: 1s;
      border-radius: 0.3em;
      font-size: 16px;
      font-weight:500;
      cursor: pointer;
      display: inline-block;
      text-align: center;
    }

    .button-4::after {
      content: "";
      position: absolute;
      top: -10px;
      left: 3%;
      width: 95%;
      height: 40%;
      background-color: var(--bg);
      transition: 0.5s;
      transform-origin: center;
    }

    .button-4::before {
      content: "";
      transform-origin: center;
      position: absolute;
      top: 80%;
      left: 3%;
      width: 95%;
      height: 40%;
      background-color: var(--bg);
      transition: 0.5s;
    }

    .button-4:hover::before, .button-4:hover::after {
      transform: scale(0)
    }

    .button-4:hover {
      box-shadow: inset 0px 0px 25px var(--drop-shadow);
    }

    .button-5 {
      display: inline-block;
      transition: all 0.2s ease-in;
      position: relative;
      overflow: hidden;
      z-index: 1;
      color: #090909;
      padding: 0.7em 1.7em;
      cursor: pointer;
      font-size: 18px;
      border-radius: 0.5em;
      background: #e8e8e8;
      border: 1px solid #e8e8e8;
      text-align: center;
    }

    .button-5:before {
      content: "";
      position: absolute;
      left: 50%;
      transform: translateX(-50%) scaleY(1) scaleX(1.25);
      top: 100%;
      width: 140%;
      height: 180%;
      background-color: rgba(0, 0, 0, 0.05);
      border-radius: 50%;
      display: block;
      transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
      z-index: -1;
    }

    .button-5:after {
      content: "";
      position: absolute;
      left: 55%;
      transform: translateX(-50%) scaleY(1) scaleX(1.45);
      top: 180%;
      width: 160%;
      height: 190%;
      background-color: var(--black);
      border-radius: 50%;
      display: block;
      transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
      z-index: -1;
    }

    .button-5:hover {
      color: #ffffff;
      border: 1px solid var(--black);
    }

    .button-5:hover:before {
      top: -35%;
      background-color: var(--black);
      transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
    }

    .button-5:hover:after {
      top: -45%;
      background-color: var(--black);
      transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
    }
  </style>


<script>
        let currentIndex = 0;
        const images = [
          "static/images/pattern-bg-YQ0.jpg",
          "static/images/pattern-bg-YQ1.jpg",
          "static/images/pattern-bg-YQ2.jpg",
        ];

        function changeBackgroundImage() {
          const backgroundElement = document.querySelector(".background");
          backgroundElement.style.backgroundImage = `url(${images[currentIndex]})`;
          currentIndex = (currentIndex + 1) % images.length;
        }

        setInterval(changeBackgroundImage, 5000);

        window.onload = changeBackgroundImage;

        const statistic = document.getElementById('statistic');

        if(statistic){
        function animateValue(id, start, end, duration) {
        const range = end - start;
        const minTimer = 50;
        const stepTime = Math.max(Math.floor(duration / range), minTimer);

        let startTime = new Date().getTime();
        let endTime = startTime + duration;
        let timer;

        function run() {
          let now = new Date().getTime();
          let remaining = Math.max((endTime - now) / duration, 0);
          let value = Math.round(end - (remaining * range));
          document.getElementById(id).innerHTML = value;
          if (value === end) {
            clearInterval(timer);
          }
        }

        timer = setInterval(run, stepTime);
        run();
      }

      document.addEventListener("DOMContentLoaded", function() {
        animateValue("stat1", 0, 64, 3000);
        animateValue("stat2", 0, 56, 3000);
        animateValue("stat3", 0, 19, 3000);
        animateValue("stat4", 0, 53, 3000);
      });
      }



      const gallery = document.getElementById('gallery');
      if(gallery){
      function changeImage(thumbnail) {
      const mainImage = document.getElementById('main-image');
      mainImage.classList.add('fade-out');

      document.querySelectorAll('.thumbnail').forEach(thumb => thumb.classList.remove('active'));

      thumbnail.classList.add('active');

      setTimeout(() => {
      mainImage.src = thumbnail.getAttribute('data-full');
      mainImage.classList.remove('fade-out');
      mainImage.classList.add('fade-in');
      }, 1000);

      setTimeout(() => {
      mainImage.classList.remove('fade-in');
      }, 2000);
      }

      document.querySelectorAll('.thumbnail').forEach(thumbnail => {
      thumbnail.addEventListener('click', function() {
      changeImage(this);
      clearInterval(autoplayInterval);
      autoplayInterval = setInterval(autoplay, 3000);
      });
      });

      function autoplay() {
      const thumbnails = document.querySelectorAll('.thumbnail');
      let currentIndex = Array.from(thumbnails).findIndex(thumb => thumb.classList.contains('active'));
      let nextIndex = (currentIndex + 1) % thumbnails.length;
      changeImage(thumbnails[nextIndex]);
      }

      let autoplayInterval = setInterval(autoplay, 3000);
      }

      if(getComputedStyle(document.body).direction === 'rtl'){
      const logo = document.querySelector('.logo-box');
      logo.style.marginRight = '0px';
      };

</script>

    

</body>
</html>
