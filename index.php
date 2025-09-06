<?php
session_start();
include 'includes/header.php';

$photos = json_decode(file_get_contents('photos.json'), true);

if (isset($_SESSION['user'])) {
    echo "<h1>Welcome, " . $_SESSION['user'] . " (" . $_SESSION['role'] . ")</h1>";
    if ($_SESSION['role'] == 'admin') {
        echo "<div class='admin-actions'><a href='upload.php'>Add Photo</a></div>";
    }
    echo "<div class='gallery'>";
    foreach ($photos as $index => $photo) {
    echo "<div class='photo-item'>";
    echo "<img src='assets/images/" . $photo['filename'] . "' alt='" . $photo['title'] . "'>";
    echo "<h3>" . $photo['title'] . "</h3>";
    echo "<p>" . $photo['description'] . "</p>";
    echo "<p>Likes: <span id='likes-$index'>" . ($photo['likes'] ?? 0) . "</span></p>";
if ($_SESSION['role'] == 'admin') {
    echo "<button class='btn-edit' onclick=\"location.href='edit.php?id=$index'\">Edit</button> ";
    echo "<button class='btn-delete' onclick=\"if(confirm('Are you sure?')) location.href='delete.php?id=$index'\">Delete</button>";
} else {
    echo "<button class='btn-like' onclick='likePhoto($index)'>Like</button>";
}
    echo "</div>";
    }
    echo "</div>";
    echo "<div class='logout'><button class='btn-logout' onclick=\"location.href='logout.php'\">Logout</button></div>";
} else {
    echo "<h1>Login</h1>";
    echo "<form action='login.php' method='post'>";
    echo "<input type='text' name='username' placeholder='Username' required>";
    echo "<input type='password' name='password' placeholder='Password' required>";
    echo "<button type='submit'>Login</button>";
    echo "</form>";
}

include 'includes/footer.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lightbox = document.createElement('div');
    lightbox.id = 'lightbox';
    document.body.appendChild(lightbox);

    const images = document.querySelectorAll('.photo-item img');
    images.forEach(image => {
        image.addEventListener('click', e => {
            lightbox.classList.add('active');
            const img = document.createElement('img');
            img.src = image.src;
            while (lightbox.firstChild) {
                lightbox.removeChild(lightbox.firstChild);
            }
            lightbox.appendChild(img);

            const closeBtn = document.createElement('button');
            closeBtn.textContent = 'Close';
            closeBtn.id = 'lightbox-close';
            lightbox.appendChild(closeBtn);

            let scale = 1;
            let isDragging = false;
            let startX, startY, translateX = 0, translateY = 0;

            img.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
            img.style.cursor = 'grab';
            img.style.transition = 'transform 0.1s ease';

            // Mouse wheel zoom
            lightbox.addEventListener('wheel', (e) => {
                e.preventDefault();
                if (e.deltaY < 0) {
                    scale += 0.1;
                } else {
                    if (scale > 0.1) {
                        scale -= 0.1;
                    }
                }
                img.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
            });

            // Drag to pan
            img.addEventListener('mousedown', (e) => {
                isDragging = true;
                startX = e.pageX - img.offsetLeft;
                startY = e.pageY - img.offsetTop;
                img.style.cursor = 'grabbing';
            });

            img.addEventListener('mousemove', (e) => {
                if (!isDragging) return;
                e.preventDefault();
                const x = e.pageX - img.offsetLeft;
                const y = e.pageY - img.offsetTop;
                const walkX = (x - startX) * 2;
                const walkY = (y - startY) * 2;
                img.style.transform = `scale(${scale}) translate(${walkX}px, ${walkY}px)`;
            });

            img.addEventListener('mouseup', () => {
                isDragging = false;
                img.style.cursor = 'grab';
            });

            img.addEventListener('mouseleave', () => {
                isDragging = false;
                img.style.cursor = 'grab';
            });

            closeBtn.addEventListener('click', () => {
                lightbox.classList.remove('active');
            });
        });
    });
});

function likePhoto(index) {
    fetch('like.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + index
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('likes-' + index).textContent = data.likes;
            }
        });
}
</script>
