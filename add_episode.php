<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Episode Form</title>
    <style>
        .form-add-info-episode {
            width: 100%;
            margin: 5px 0;
            padding: 10px;
        }
        .form-add-info-description-episode {
            width: 100%;
            height: 100px;
            margin: 5px 0;
            padding: 10px;
        }
        .media-add button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 5px;
        }
        .image-episode {
            margin-bottom: 20px;
        }
        #add-episode-button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        #episodes-list {
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div id="add-episode">
        <div class="image-episode">
            <div id="preview-container">
                <img class="preview-image" src="icon/Ep_ Cover.png" alt="Image Preview" />
            </div>
            <input type="file" class="cover" name="cover" accept="image/*" style="display: none;" onchange="previewImage(event)">
            <button type="button" onclick="this.previousElementSibling.click()">Insert cover</button>
        </div>

        <div class="episode-info">
            <div>
                <input type="text" id="episode-name" name="ename[]" placeholder="Enter episode name" class="form-add-info-episode" required />
            </div>

            <div>
                <input type="text" id="duration" name="duration[]" placeholder="Time (hr:min:sec)" pattern="^([0-9]{1,2}):([0-5][0-9]):([0-5][0-9])$" class="form-add-info-episode" required>
            </div>  

            <div class="media-add">
                <input type="file" id="media" name="media[]" class="form-add-info-episode" style="display: none;" onchange="handleFile(event)">
                <button type="button" onclick="document.getElementById('media').click()" class="search-button">
                    Media <img src="icon/Folder Icon.png" alt="search-icon">
                </button>
            </div>

            <div>
                <input type="time" id="adding-time" name="atime[]" class="form-add-info-episode">
            </div>

            <div>
                <textarea name="descriptionE" id="descriptionE[]" class="form-add-info-description-episode"></textarea>
            </div>

            <div>
                <input type="hidden" name="ep" id="ep[]" class="form-add-info-episode" value="Ep0">
            </div>
        </div>
    </div>

    <button id="add-episode-button">Add New Episode</button>
    <div id="episodes-list"></div>

    <script>
        let episodeCount = 0;

        // Function to preview image
        function previewImage(event) {
            const file = event.target.files[0]; 
            const reader = new FileReader();
            
            reader.onload = function() {
                const preview = document.querySelector('.preview-image');
                preview.src = reader.result;  
            }
            
            if (file) {
                reader.readAsDataURL(file);
            }
        }

        // Function to handle media file selection
        function handleFile(event) {
            const file = event.target.files[0];
            const fileName = file ? file.name : "No file selected"; 
            const mediaButton = event.target.previousElementSibling;
            mediaButton.innerHTML = `Media: ${fileName}`;
        }

        // Function to add a new episode
        function addEpisode() {
            episodeCount++; 
            const episodeContainer = document.getElementById('add-episode');
            const newEpisode = episodeContainer.cloneNode(true); 
            newEpisode.querySelector('#episode-name').value = '';  
            newEpisode.querySelector('#duration').value = '';  
            newEpisode.querySelector('#adding-time').value = '';  
            newEpisode.querySelector('#descriptionE').value = '';  
            newEpisode.querySelector('[name="ep"]').value = `Ep${episodeCount}`; 
            
            // Add the new episode form to the page
            document.getElementById('episodes-list').appendChild(newEpisode);
        }

        // Event listener for adding new episodes
        document.getElementById('add-episode-button').addEventListener('click', addEpisode);
    </script>
</body>
</html>
