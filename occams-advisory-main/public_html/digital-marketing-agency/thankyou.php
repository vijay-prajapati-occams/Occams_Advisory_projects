<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All-in-One Digital Marketing Solution</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        /* General Styles & Font Import */
        :root {
            --primary-blue: rgb(0, 134, 188); /* #0086BC */
            --primary-orange: rgb(240, 107, 33); /* #F06B21 */
            --dark-blue: #0C84BC;
            --bright-orange: #EF6A24;
            --black: #000000;
            --white: #FFFFFF;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            line-height: 1.6;
            color: var(--black);
            background-color: var(--white);
        }

        /* Header & Logo */
        .header {
            background-color: var(--white);
            padding: 15px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: flex-start; /* Aligns logo to the left */
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000; /* Ensures header is on top */
            box-sizing: border-box;
        }

        .header .logo {
            height: 45px; /* Adjust logo height as needed */
            width: auto;
            max-width: 200px; /* Prevent logo from getting too wide */
        }

        /* Typography */
        h1 {
            font-family: 'Inter', sans-serif;
            font-weight: 500; /* Inter_Medium */
            font-size: 75px;
            color: var(--primary-blue);
            line-height: 1.1;
            margin-bottom: 30px;
        }

        h2 {
            font-family: 'Inter', sans-serif;
            font-weight: 700; /* Inter_Bold */
            font-size: 40px;
            color: var(--primary-orange);
            margin-bottom: 20px;
        }

        h3 {
            font-family: 'Inter', sans-serif;
            font-weight: 700; /* Inter_Bold */
            font-size: 26px;
            color: var(--dark-blue);
            margin-bottom: 15px;
        }

        h4 {
            font-family: 'Inter', sans-serif;
            font-weight: 500; /* Inter_Medium */
            font-size: 20px;
            color: var(--black);
            margin-bottom: 10px;
        }

        p, label, input, textarea, button {
            font-family: 'Inter', sans-serif;
            font-size: 18px;
        }

        /* Layout & Responsiveness */
        .container {
            display: flex;
            flex-direction: column; /* Default for mobile */
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            gap: 40px; /* Space between content and form */
        }

        .content-section {
            flex: 2; /* Takes more space on larger screens */
            padding-right: 20px; /* Add some padding for visual separation */
        }

        .form-section {
            flex: 1; /* Takes less space on larger screens */
            position: sticky; /* Makes it stick when scrolling, if content is long */
            top: 100px; /* Adjusted to account for fixed header height + margin */
            align-self: flex-start; /* Aligns to the top */
        }

        @media (min-width: 992px) { /* Desktop layout */
            .container {
                flex-direction: row;
                justify-content: space-between;
                align-items: flex-start; /* Align items to the top */
            }
            .content-section {
                padding-right: 0; /* Reset padding */
            }
        }

        /* Contact Form Styles */
        .contact-form-container {
            background-color: var(--white);
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px; /* Limit form width */
            box-sizing: border-box; /* Include padding in width */
            margin-left: auto; /* Push to the right on large screens */
        }
        @media (max-width: 991px) { /* Center form on smaller screens */
            .contact-form-container {
                margin-left: auto;
                margin-right: auto;
            }
            .form-section {
                position: static; /* Remove sticky on smaller screens */
                margin-top: 20px; /* Add some space if it was sticky */
            }
        }

        .contact-form-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--primary-blue);
            font-size: 30px; /* Slightly smaller for form title */
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--black);
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 18px;
            box-sizing: border-box; /* Ensures padding doesn't increase width */
            transition: border-color 0.3s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #aaa; /* Faded message color */
            font-style: italic;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--primary-orange);
            outline: none;
            box-shadow: 0 0 0 3px rgba(240, 107, 33, 0.2);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-button {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: var(--primary-orange);
            color: var(--white);
            border: none;
            border-radius: 5px;
            font-size: 20px;
            font-weight: 700; /* Inter_Bold */
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .submit-button:hover {
            background-color: var(--bright-orange);
            transform: translateY(-2px);
        }

        /* Responsive Adjustments for Typography */
        @media (max-width: 768px) {
            h1 {
                font-size: 55px;
            }
            h2 {
                font-size: 32px;
            }
            h3 {
                font-size: 22px;
            }
            h4 {
                font-size: 18px;
            }
            p, label, input, textarea, button {
                font-size: 16px;
            }
            .header .logo {
                height: 35px; /* Smaller logo on mobile */
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 40px;
            }
            h2 {
                font-size: 28px;
            }
            .container {
                margin: 20px auto;
                padding: 15px;
            }
            .contact-form-container {
                padding: 20px;
            }
        }
        .text-center{
    text-align: center;
        }
    </style>
    
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<?php
include "tag_manager.php";
?>

</head>
<body>

    <header class="header">
        <img src="logo_email.png" alt="Occams Digital Logo" class="logo">
    </header>

    <div class="container">
        <div class="content-section text-center">
            <h1>Thank you for contacting us!</h1>
  <p>We’ll get back to you as soon as possible.</p>
        </div>
    </div>

</body>
</html>