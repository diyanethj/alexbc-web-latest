<?php require_once __DIR__ . '/site-db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Standalone Counter</title>
</head>
<body style="margin: 0; padding: 0; background: #f4f4f4; font-family: 'Segoe UI', Arial, sans-serif;">
    <div style="width: 100vw; margin: 0; padding: 20px 0; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2); text-align: center; color: #ffffff; position: relative; overflow: hidden;">
        <div style="display: inline-block; padding: 15px 30px; border-radius: 10px; background: rgba(255, 255, 255, 0.1);">
            <span id="counter" style="color:black; font-size: 48px; font-weight: 700; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); display: block;">0</span>
            <span style="color:black; font-size: 20px; font-weight: 400; text-transform: uppercase; letter-spacing: 1px;">Projects Completed</span>
        </div>
        <style>
            @media screen and (max-width: 600px) {
                #counter {
                    font-size: 36px !important;
                }
                div[style*='padding: 15px 30px'] {
                    padding: 10px 20px !important;
                }
                div[style*='padding: 15px 30px'] span:last-child {
                    font-size: 16px !important;
                }
            }
            @media screen and (max-width: 400px) {
                #counter {
                    font-size: 28px !important;
                }
                div[style*='padding: 15px 30px'] {
                    padding: 8px 15px !important;
                }
                div[style*='padding: 15px 30px'] span:last-child {
                    font-size: 14px !important;
                }
            }
        </style>
    </div>

    <script>
        const counter = document.getElementById('counter');
        const target = 100; // Target value
        let count = 0;
        const speed = 50; // Speed of increment (ms)

        function updateCounter() {
            if (count < target) {
                count += 1;
                counter.textContent = count;
                setTimeout(updateCounter, speed);
            } else {
                counter.textContent = target;
            }
        }
        updateCounter();
    </script>
</body>
</html>
