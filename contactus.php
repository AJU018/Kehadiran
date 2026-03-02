<?php
// Start session if needed
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Sistem Kehadiran TPP</title>
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc, #cfdef3); /* Soft gradient background */
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            position: relative;
        }

        .contact-container {
            display: flex;
            justify-content: space-between; /* Space between form and address/map */
            background: linear-gradient(145deg, #ffffff, #e6e6e6); /* Light gradient background */
            padding: 30px;
            border-radius: 20px;
            box-shadow: 20px 20px 50px rgba(0, 0, 0, 0.1), -20px -20px 50px rgba(255, 255, 255, 0.9);
            max-width: 800px; /* Increased width to accommodate both sections */
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .form-container {
            max-width: 400px; /* Set a max width for the form */
            flex: 1; /* Allow form to take available space */
            margin-right: 20px; /* Space between form and map */
        }

        .map-container {
            flex: 1; /* Allow map to take available space */
            max-width: 400px; /* Set a max width for the map */
            height: 100%; /* Ensure the map fills the height */
            border-radius: 10px; /* Rounded corners */
            overflow: hidden; /* Prevent overflow */
            margin-top: 30px; Added margin to lower the iframe
        }

        h2 {
            text-align: center;
            color: #4b0082; /* Dark purple color */
            margin-bottom: 20px;
        }

        .logo {
            display: block;
            margin: 0 auto 20px; /* Center the logo and add margin */
            width: 80px; /* Set a suitable width */
            height: auto; /* Keep the aspect ratio */
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            position: relative; /* For positioning copyright */
        }

        input, select, textarea {
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #0056b3; /* Border color */
            background-color: #f9f9f9;
            transition: border-color 0.3s, box-shadow 0.3s;
            box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.1), inset -2px -2px 5px rgba(255, 255, 255, 0.7);
        }

        input:focus, select:focus, textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
            outline: none;
        }

        button {
            background-color: #4b0082; /* Button background color */
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s, transform 0.2s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        button:hover {
            background-color: #3d0069; /* Darker shade on hover */
            transform: translateY(-2px); /* Lift effect on hover */
        }

        .footer-text {
            margin-top: 20px;
            font-size: 12px;
            color: #888; /* Footer text color */
            text-align: center; /* Center align text */
            position: absolute; /* Position footer inside form */
            bottom: -20px; /* Adjust position if needed */
            left: 0;
            right: 0; /* Center it horizontally */
        }

        .footer-text a {
            color: #007bff; /* Link color */
            text-decoration: none; /* No underline */
            transition: color 0.3s; /* Smooth transition */
        }

        .footer-text a:hover {
            color: #0056b3; /* Darker link color on hover */
        }

        .back-link {
            display: block;
            color: #007bff; /* Link color */
            text-decoration: none; /* No underline */
            font-size: 14px; /* Smaller font size to match other links */
            text-align: center; /* Center the link */
            transition: color 0.3s; /* Smooth transition */
        }

        .back-link:hover {
            color: #0056b3; /* Darker shade on hover */
        }

        .address {
            text-align: center; /* Center align the address */
            font-size: 12px; /* Reduced font size for the address */
            /* padding: 1px; Padding inside the border */
            background-color: #f9f9f9; /* Background color */
            /* margin-top: 20px; Add some margin on top */
            /* border-radius: 10px; Rounded corners */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Subtle shadow */
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <div class="form-container">
            <img src="gambar/jata-ilp-removebg-preview.png" alt="ILP Kuala Langat JTM" class="logo"> <!-- Image of ILP Kuala Langat -->
            <h2>Contact Us</h2>
            <form class="contact-form" method="POST" action="">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="tel" name="phone" placeholder="Your Phone Number" required>
                <select name="subject" required>
                    <option value="">Select Subject</option>
                    <option value="General Inquiry">General Inquiry</option>
                    <option value="Support">Support</option>
                    <option value="Feedback">Feedback</option>
                </select>
                <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                <button type="submit">Submit</button>
                <a href="login.php" class="back-link">Back to Login</a> 
                <div class="footer-text">© 2024 Institut Latihan Perindustrian Kuala Langat</div>
            </form>
        </div>
        <div class="map-container">
            <h2>Location</h2>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31705.840872297363!2d101.45727024943383!3d2.8200554446188255!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc0c03f6005ed9%3A0x58b69ffecabc3b63!2sInstitut%20Latihan%20Perindustrian%20Kuala%20Langat!5e0!3m2!1sen!2smy!4v1697461319184!5m2!1sen!2smy" 
                width="100%" 
                height="355" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy"></iframe>
            <div class="address">
                <p>Institut Latihan Perindustrian Kuala Langat</p>
                <p>Jalan TL 2/5, Taman TL,</p>
                <p>42700 Banting, Selangor, Malaysia</p>
            </div>
        </div>
    </div>
</body>
</html>