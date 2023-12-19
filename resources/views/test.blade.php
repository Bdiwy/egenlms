<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copy Link Example with Bootstrap</title>

    <!-- Include Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .copy-button {
            cursor: pointer;
        }
    </style>
</head>
<body class="container mt-5">

<!-- Example list of links using Bootstrap styling -->
<ul class="list-group">
    <li class="list-group-item">
        <div class="row">
            <div class="col-6">
                <span>Link 1: </span>
                <a href="https://example.com/link1" id="link1">https://example.com/link1</a>
            </div>
            <div class="col-6 text-end">
                <button class="btn btn-primary copy-button" onclick="copyToClipboard('link1')">Copy</button>
            </div>
        </div>
    </li>
    <li class="list-group-item">
        <div class="row">
            <div class="col-6">
                <span>Link 2: </span>
                <a href="https://example.com/link2" id="link2">https://example.com/link2</a>
            </div>
            <div class="col-6 text-end">
                <button class="btn btn-primary copy-button" onclick="copyToClipboard('link2')">Copy</button>
            </div>
        </div>
    </li>
    <!-- Add more links as needed -->
</ul>

<script>
    function copyToClipboard(linkId) {
        var linkText = document.getElementById(linkId).innerText;

        // Create a temporary input element
        var tempInput = document.createElement("input");
        tempInput.value = linkText;
        document.body.appendChild(tempInput);

        // Select the text in the input element
        tempInput.select();
        tempInput.setSelectionRange(0, 99999); /* For mobile devices */

        // Use the Clipboard API to copy the text to the clipboard
        document.execCommand('copy');

        // Remove the temporary input element
        document.body.removeChild(tempInput);

        // Provide some visual feedback (optional)
        alert('Link copied to clipboard: ' + linkText);
    }
</script>

<!-- Include Bootstrap 5 JS (Popper.js and Bootstrap JS) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
