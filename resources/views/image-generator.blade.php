
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AI Image Generator</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm mx-auto" style="max-width: 800px;">

        <div class="card-body p-4">

            <h2 class="mb-2">AI Image Generator</h2>

            <p class="text-muted">
                Describe the image you want to generate.
            </p>

            <form id="imageForm">

                <div class="mb-3">

                    <label class="form-label">
                        Image Description
                    </label>

                    <textarea
                        name="prompt"
                        class="form-control"
                        rows="5"
                        maxlength="1000"
                        placeholder="Describe your image..."
                        required
                    ></textarea>

                </div>

                <div class="row mb-3">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Image Size</label>

                        <select name="size" class="form-select">
                            <option value="1024x1024" selected>Square</option>
                            <option value="1024x1536">Portrait</option>
                            <option value="1536x1024">Landscape</option>
                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Quality</label>

                        <select name="quality" class="form-select">
                            <option value="low" selected>Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>

                    </div>

                </div>

                <button type="submit"
                        id="generateBtn"
                        class="btn btn-primary w-100">

                    Generate Image

                </button>

            </form>

            <div id="loading"
                 class="text-center mt-4 d-none">

                <div class="spinner-border text-primary"></div>

                <p class="mt-2">
                    Generating your image. Please wait...
                </p>

            </div>

            <div id="errorMessage"
                 class="alert alert-danger mt-3 d-none">
            </div>

            <div id="result"
                 class="text-center mt-4 d-none">

                <img id="generatedImage"
                     alt="Generated AI image"
                     class="img-fluid rounded shadow-sm">

                <div class="mt-3">

                    <a id="downloadBtn"
                       class="btn btn-success"
                       download>

                        Download Image

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const form = document.getElementById('imageForm');
const button = document.getElementById('generateBtn');
const loading = document.getElementById('loading');
const result = document.getElementById('result');
const errorBox = document.getElementById('errorMessage');

form.addEventListener('submit', async function (event) {

    event.preventDefault();

    button.disabled = true;
    loading.classList.remove('d-none');
    result.classList.add('d-none');
    errorBox.classList.add('d-none');

    try {

        const response = await fetch(
            "{{ route('image.generate') }}",
            {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .content,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || 'Image generation failed.'
            );
        }

        document.getElementById('generatedImage').src =
            data.data.url;

        document.getElementById('downloadBtn').href =
            data.data.url;

        document.getElementById('downloadBtn').download =
            data.data.filename;

        result.classList.remove('d-none');

    } catch (error) {

        errorBox.textContent = error.message;
        errorBox.classList.remove('d-none');

    } finally {

        button.disabled = false;
        loading.classList.add('d-none');

    }

});

</script>

</body>
</html>
