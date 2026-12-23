<?php
// Pages can pass their own cards by setting $cardStackItems before including this file.
// Each item is either ['text' => '...'] for a single statement, or ['title' => '...', 'body' => '...'].
$cardStackItems = $cardStackItems ?? [
    ['text' => 'After seeing this play out enough times, the <br class="lg:flex hidden"> pattern becomes hard to ignore.'],
    ['text' => 'SIGNAL IN THE NOISE was written <br class="lg:flex hidden"> from inside that gap.'],
    ['text' => 'Not to explain AI, but to make <br class="lg:flex hidden"> it understandable, usable, and reliable.'],
];

// Same stacking rhythm as before, shifted down to clear the fixed header (lg:h-25 = 100px, h-20 = 80px).
$cardStackPositions = [
    'top-28 lg:top-33 z-10 pt-5',
    'top-60 lg:top-65 z-20 pt-10',
    'top-95 lg:top-100 z-30 pt-10',
];
?>

<section class="w-full">
    <div id="cards" class="container mx-auto px-5 sm:px-10">
        <?php foreach (array_values($cardStackItems) as $index => $item): ?>
            <div class="card sticky <?php echo $cardStackPositions[$index] ?? end($cardStackPositions); ?>">
                <div class="card-inner as-card-stack-panel">
                    <div class="as-card-stack-grid">
                        <div class="as-card-stack-number"><?php echo $index + 1; ?></div>

                        <?php if (!empty($item['title'])): ?>
                            <div>
                                <p class="as-card-stack-title"><?php echo $item['title']; ?></p>

                                <p class="as-card-stack-body"><?php echo $item['body']; ?></p>
                            </div>
                        <?php else: ?>
                            <p class="lg:text-[40px] sm:text-3xl text-2xl font-semibold as-card-stack-text">
                                <?php echo $item['text']; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="h-[28vh] md:h-[26vh]"></div>
    </div>
</section>

<style>
    #cards {
        width: 100%;
    }

    #cards .card {
        width: 100%;
    }

    .as-card-stack-panel {
        width: 100%;
        /* min-height: 22rem; */
        border-radius: 2rem;
        overflow: hidden;
        box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.25);
        background: linear-gradient(146.18deg, #0C84BC 10.48%, #1658A5 86.16%);
    }

    .as-card-stack-grid {
        width: 100%;
        min-height: 20rem;
        display: grid;
        grid-template-columns: 8.25rem minmax(0, 1fr);
        align-items: center;
        gap: 1.75rem;
        padding: 3rem 4.5rem 3rem 3rem;
    }

    .as-card-stack-number {
        color: #FFF;
        font-family: "Inter", sans-serif;
        font-size: 7.5rem;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        text-align: center;
    }

    .as-card-stack-text {
        margin: 0;
        color: #FFF;
        font-family: "Inter", sans-serif;
        line-height: 2.625rem;
    }

    .as-card-stack-title {
        margin: 0;
        color: #FFF;
        font-family: "Inter", sans-serif;
        font-size: 2rem;
        font-style: normal;
        font-weight: 600;
        line-height: 2.625rem;
    }

    .as-card-stack-body {
        margin: 0.625rem 0 0 0;
        color: #FFF;
        font-family: "Inter", sans-serif;
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 400;
        line-height: 1.75rem;
    }

    @media (max-width: 767px) {
        .as-card-stack-panel {
            min-height: auto;
            border-radius: 1.5rem;
        }

        .as-card-stack-grid {
            min-height: auto;
            grid-template-columns: 1fr;
            align-items: start;
            gap: 0.75rem;
            padding: 2rem 1.5rem;
        }

        .as-card-stack-number {
            font-size: 4.75rem;
            text-align: left;
        }

        .as-card-stack-text {
            /* font-size: 1.5rem; */
            line-height: 2rem;
        }

        .as-card-stack-title {
            font-size: 1.5rem;
            line-height: 2rem;
        }

        .as-card-stack-body {
            font-size: 1rem;
            line-height: 1.625rem;
        }
    }
</style>