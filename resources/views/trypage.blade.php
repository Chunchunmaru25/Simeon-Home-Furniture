<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horizontal Scroll with Click Popup</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 40px;
        }

        /* Scroll wrapper: allows popups to escape */
        .scroll-wrapper {
            position: relative;
            overflow: visible;
            /* popups can escape */
            border: 1px solid #ccc;
            padding: 10px;
            width: 600px;
            margin: 0 auto;
        }

        /* Horizontal scrolling container */
        .scroll-container {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            overflow-y: hidden;
            padding-bottom: 10px;
            /* space for scrollbar */
            scrollbar-width: thin;
        }

        .scroll-container::-webkit-scrollbar {
            height: 6px;
        }

        .scroll-container::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 3px;
        }

        /* Scroll items */
        .item {
            flex-shrink: 0;
            width: 120px;
            height: 120px;
            background: #eee;
            border-radius: 8px;
            position: relative;
            /* popup positions relative to this */
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
        }

        /* Popup */
        .popup {
            position: absolute;
            top: 100%;
            /* below the item */
            left: 50%;
            transform: translateX(-50%) translateY(8px);
            background: white;
            padding: 10px 12px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            white-space: nowrap;
            display: none;
            /* hidden by default */
            z-index: 999;
        }

        /* Optional arrow */
        .popup::before {
            content: "";
            position: absolute;
            top: -6px;
            left: 50%;
            transform: translateX(-50%);
            border-width: 6px;
            border-style: solid;
            border-color: transparent transparent white transparent;
        }
    </style>
</head>

<body>

    <h2>Click Item to Show Popup</h2>

    <div class="scroll-wrapper">
        <div class="scroll-container">
            <div class="item" data-description="This is description for Item 1">Item 1</div>
            <div class="item" data-description="This is description for Item 2">Item 2</div>
            <div class="item" data-description="This is description for Item 3">Item 3</div>
            <div class="item" data-description="This is description for Item 4">Item 4</div>
            <div class="item" data-description="This is description for Item 5">Item 5</div>
            <div class="item" data-description="This is description for Item 6">Item 6</div>
        </div>
    </div>

    <!-- single popup element -->
    <div class="popup" id="popup"></div>

    <script>
        const items = document.querySelectorAll('.item');
        const popup = document.getElementById('popup');

        items.forEach(item => {
            item.addEventListener('click', (e) => {
                const rect = item.getBoundingClientRect();
                const scrollRect = document.querySelector('.scroll-wrapper').getBoundingClientRect();

                // Set popup content
                popup.textContent = item.dataset.description;

                // Position popup relative to scroll wrapper
                popup.style.left = rect.left - scrollRect.left + rect.width / 2 + 'px';
                popup.style.top = rect.bottom - scrollRect.top + 'px';

                // Show popup
                popup.style.display = 'block';
            });
        });

        // Hide popup when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.classList.contains('item')) {
                popup.style.display = 'none';
            }
        });
    </script>

</body>

</html>
