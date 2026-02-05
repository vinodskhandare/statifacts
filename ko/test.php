<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What's the Next Step</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #0a1f44; /* Dark blue background */
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .steps-container {
            width: 90%;
            max-width: 800px;
            background-color: #0a1f44;
            border-radius: 10px;
            padding: 40px 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .step {
            display: flex;
            align-items: flex-start;
            position: relative;
            margin-bottom: 40px;
        }

        .step-icon {
            width: 69px;
            height: 58px;
            background-color: #1f3b73; /* Slightly lighter background for icons */
            border: 2px solid white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            margin-right: 20px;
            color: white;
        }

        .step-content {
            max-width: 600px;
        }

        .step-title {
            font-weight: bold;
            font-size: 18px;
            margin: 0 0 8px 0;
        }

        .step-description {
            margin: 0;
            font-size: 15px;
            line-height: 1.6;
        }

        /* Dotted connector line */
        .dotted-line {
            position: absolute;
            left: 30px;
            top: 70px;
            width: 2px;
            height: 40px;
            background: repeating-linear-gradient(
                to bottom,
                white,
                white 4px,
                transparent 4px,
                transparent 8px
            );
        }

        .step:last-of-type .dotted-line {
            display: none; /* Hide the last dotted line */
        }

        /* Heading style */
        .steps-heading {
            text-align: center;
            font-size: 24px;
            margin-bottom: 30px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="steps-container">
        <div class="steps-heading">What's the Next Step</div>
        <div class="step">
            <div class="step-icon">📄</div>
            <div class="step-content">
                <p class="step-title">Drafting sample pages based on your requirements:</p>
                <p class="step-description">We'll create a preliminary version of the pages, ensuring they align with the specifications provided.</p>
            </div>
            <div class="dotted-line"></div>
        </div>

        <div class="step">
            <div class="step-icon">📞</div>
            <div class="step-content">
                <p class="step-title">Our team will call you with research analysts:</p>
                <p class="step-description">A dedicated team member, along with our research analysts, will reach out to discuss your project in depth.</p>
            </div>
            <div class="dotted-line"></div>
        </div>

        <div class="step">
            <div class="step-icon">📋</div>
            <div class="step-content">
                <p class="step-title">To get a better understanding of your requirements:</p>
                <p class="step-description">This call will help clarify your specific needs, ensuring we tailor our solutions to meet your expectations accurately.</p>
            </div>
            <div class="dotted-line"></div>
        </div>

        <div class="step">
            <div class="step-icon">📊</div>
            <div class="step-content">
                <p class="step-title">Visualization will take approximately 25-30 minutes:</p>
                <p class="step-description">This process includes designing and organizing content to give you a clear visual representation of the final output.</p>
            </div>
            <div class="dotted-line"></div>
        </div>

        <div class="step">
            <div class="step-icon">✉️</div>
            <div class="step-content">
                <p class="step-title">Samples will be sent via email:</p>
                <p class="step-description">Once completed, the draft pages will be shared with you via email for review and feedback.</p>
            </div>
        </div>
    </div>
</body>
</html>
