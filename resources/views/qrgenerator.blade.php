<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Your Roles, ') }} {{ Auth::user()->roles }}
        </h2>
    </x-slot>

    <div class="ml-4">
        <form id="qr-form" method="post" action="{{ route('generate-qrcode') }}">
            @csrf
            <div class="flex my-5 ">
                <label for="url" class="m-5 font-bold text-2xl">Enter URL : </label>
                <input type="text" id="url" name="url" autocomplete="off"
                    class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-[30%]">
                <button type="submit" class="mx-5 bg-blue-700 font-bold p-2 text-white rounded-md">Generate QR
                    Code</button>
        </form>
    </div>
    <p class="text-2xl mt-14 ml-5 font-bold mb-5">Preview Code : </p>
    <div class="ml-5">
        <div id="qr-code-container">
            <!-- QR code will be displayed here -->
        </div>
        <button id="download-button" class="hidden bg-blue-700 my-2 rounded-md p-2 text-white font-bold">Download
            QR
            Code</button>
    </div>
    </div>

    <script>
        // JavaScript code to handle form submission and display QR code
        document.getElementById('qr-form').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission

            var form = this;
            var url = form.querySelector('#url').value;

            // Make a POST request to generate QR code
            fetch(form.action, {
                    method: form.method,
                    body: new URLSearchParams(new FormData(form))
                })
                .then(response => response.json())
                .then(data => {
                    // Create a new Image element
                    var img = new Image();

                    // When the Image has loaded
                    img.onload = function() {
                        // Display the QR code in the container
                        var qrCodeContainer = document.getElementById('qr-code-container');
                        qrCodeContainer.innerHTML = '';
                        qrCodeContainer.appendChild(img);

                        // Show the download button
                        document.getElementById('download-button').style.display = 'block';
                    };

                    // Set the src attribute of the Image element to the SVG data
                    img.src = 'data:image/svg+xml;base64,' + data.qrCode;
                })
                .catch(error => console.error('Error:', error));
        });

        // JavaScript code to handle downloading the QR code as PNG
        document.getElementById('download-button').addEventListener('click', function() {
            var qrCodeImage = document.querySelector('#qr-code-container img');
            if (qrCodeImage) {
                // Create a canvas element to draw the SVG image
                var canvas = document.createElement('canvas');
                var context = canvas.getContext('2d');
                canvas.width = qrCodeImage.width;
                canvas.height = qrCodeImage.height;
                context.drawImage(qrCodeImage, 0, 0);

                // Convert the canvas to PNG format
                var dataUrl = canvas.toDataURL('image/png');

                // Create a temporary anchor element to trigger the download
                var downloadLink = document.createElement('a');
                downloadLink.href = dataUrl;
                downloadLink.download = 'qr_code.png'; // Change the filename extension as needed
                downloadLink.click();
            }
        });
    </script>
</x-app-layout>
