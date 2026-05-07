<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="header">
        <h1><a href='#'><span class="logo">View Transition API Demo</span><br />
        By Sam Ward
        </a></h1>
        <a href='https://linkedin.com/in/sam-ward-2a2102b4/?skipRedirect=true' target="_blank">LinkedIn</a>
    </nav>
    <main>
        <section class="grid">
            <?php for ($i = 1; $i <= 30; $i++): ?>
                    <article
                        id="card-<?php echo $i; ?>"
                        class="card"
                        style="view-transition-name: card-<?php echo $i; ?>">
                        <a
                            href="#card-<?php echo $i; ?>">
                            <img
                                src="https://picsum.photos/id/<?php echo 0 + $i; ?>/600/400" 
                                loading="lazy"
                                width="600"
                                height="400"
                                style="view-transition-name: card-<?php echo $i; ?>-img;"/>
                            <div
                                class="card__content"
                                style="view-transition-name: card-<?php echo $i; ?>-content;">
                                <h2>Card <?php echo $i; ?></h2>
                                <div
                                    class="card__body"
                                    style="view-transition-name: card-<?php echo $i; ?>-body;">
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptas, voluptate.</p>
                                </div>
                            </div>
                        </a>
                    </article>
            <?php endfor; ?>
        </section>
    </main>
    <script>
        function handleCardClick(event) {
            event.preventDefault();
            const card = event.currentTarget.parentElement;
            const cardId = card.id;
            const transition = document.startViewTransition(() => {
                window.location.hash = cardId;
            });
            transition.ready.then(() => {
                const oldMatrix = new DOMMatrix(boxGroupKeyframes[0].transform);
                const rectbefore = {
                    width: boxGroupKeyframes[0].width.split('px')[0],
                    height: boxGroupKeyframes[0].height.split('px')[0],
                    left: oldMatrix.e,
                    top: oldMatrix.f,
                };
            });
        }

        function init() {
            const cards = document.querySelectorAll('.card a');
            if (!cards || cards.length === 0) {
                return;
            }
            cards.forEach(card => {
                card.addEventListener('click', handleCardClick);
            });
        }

        init();
        
    </script>
</body>
</html>