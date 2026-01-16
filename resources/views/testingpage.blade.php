<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Folder Stack with Add/Edit</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f0f0f0;
            font-family: Arial, sans-serif;
        }

        .share__btn {
            width: 100px;
            height: 70px;
            border: none;
            background: none;
            cursor: pointer;
            perspective: 800px;
            position: relative;
        }

        /* =========================
   FOLDER BASE
========================= */
        .folder-stack {
            position: relative;
            width: 100%;
            height: 100%;
            border-radius: 8px;
            overflow: visible;
        }

        .folder-stack::before,
        .folder-stack::after {
            z-index: 30;
            /* folder skin */
        }


        /* Folder body */
        .folder-stack::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, #f9d776, #e6b95b);
            border-radius: 8px;
            box-shadow:
                inset 0 0 0 1px rgba(0, 0, 0, .08),
                0 6px 14px rgba(0, 0, 0, .25);
        }

        /* Folder tab */
        .folder-stack::after {
            content: "";
            position: absolute;
            top: -8px;
            left: 10px;
            width: 36px;
            height: 14px;
            background: #f9d776;
            border-radius: 6px 6px 0 0;
            box-shadow: inset 0 0 0 1px rgba(0, 0, 0, .08);
        }

        /* Folder label */
        .folder-label {
            position: absolute;
            bottom: 6px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: bold;
            color: #333;
            z-index: 35;
        }

        .folder-stack img {
            position: absolute;
            bottom: 6px;
            left: 6%;
            width: 86%;
            height: 78%;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, .2);

            z-index: 2;
            /* UNDER folder body */

            transition: transform .45s cubic-bezier(.25, .8, .25, 1),
                z-index .2s;
            transform:
                translateX(var(--x, 0px)) translateY(var(--y, 0px)) rotate(var(--r, 0deg));
            transform-origin: bottom center;
        }


        /* =========================
   ACTION BUTTONS
========================= */
        .actions {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            display: flex;
            gap: 8px;
            opacity: 0;
            transition: .4s ease;
            z-index: 20;
        }

        .actions a {
            width: 32px;
            height: 32px;
            background: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 32px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 3px 6px rgba(0, 0, 0, .25);
        }

        .share__btn.open .actions {
            opacity: 1;
            transform: translateX(-50%) translateY(-50px);
        }
    </style>
</head>

<body>

    <button id="folderBtn" class="share__btn">
        <div class="folder-stack">
            <span class="folder-label">Folder 1</span>

            <img src="https://picsum.photos/id/237/200/300">
            <img src="https://picsum.photos/seed/a/200/300">
            <img src="https://picsum.photos/seed/b/200/300">
            <img src="https://picsum.photos/seed/c/200/300">
            <img src="https://picsum.photos/seed/d/200/300">
            <img src="https://picsum.photos/id/237/200/300">
            <img src="https://picsum.photos/seed/a/200/300">
            <img src="https://picsum.photos/seed/b/200/300">
            <img src="https://picsum.photos/seed/c/200/300">
            <img src="https://picsum.photos/seed/d/200/300">
            <img src="https://picsum.photos/id/237/200/300">
            <img src="https://picsum.photos/seed/a/200/300">
            <img src="https://picsum.photos/seed/b/200/300">
            <img src="https://picsum.photos/seed/c/200/300">
            <img src="https://picsum.photos/seed/d/200/300">

            <!-- Action buttons -->
            <div class="actions">
                <a href="#" class="add-new">+</a>
                <a href="#" class="edit">✎</a>
            </div>
        </div>
    </button>


    <script>
        const folderBtn = document.getElementById("folderBtn");
        const images = folderBtn.querySelectorAll("img");

        function layoutImages(open = false) {
            const count = images.length;
            const spread = open ? 20 : 6;
            const rotate = open ? 6 : 2;
            const lift = open ? 90 : 0;

            images.forEach((img, i) => {
                const mid = (count - 1) / 2;
                const offset = i - mid;

                img.style.setProperty("--x", `${offset * spread}px`);
                img.style.setProperty("--r", `${offset * rotate}deg`);
                img.style.setProperty("--y", open ? `-${lift}px` : `0px`);
                img.style.zIndex = i + 1;
            });
        }

        layoutImages();

        folderBtn.addEventListener("click", e => {
            e.stopPropagation();
            folderBtn.classList.toggle("open");
            layoutImages(folderBtn.classList.contains("open"));
        });

        document.addEventListener("click", () => {
            folderBtn.classList.remove("open");
            layoutImages(false);
        });
    </script>


</body>

</html>
