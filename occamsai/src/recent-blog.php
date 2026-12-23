<?php include 'blogs-data.php';
// Ensure $blogs is defined to avoid "Undefined variable" errors when the included file
// doesn't set it (e.g., missing file or different variable name).
if (!isset($blogs) || !is_array($blogs)) {
    $blogs = [];
} ?>

<div class="border border-[#C9C9C9] rounded-2xl p-5 h-full">
    <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black mt-2 xl:mb-8 mb-5">
        Recent Posts
    </h1>

    <div class="space-y-3 md:text-lg text-base font-normal text-black">
        <?php
        // Exclude the blog currently being viewed from the Recent Posts list.
        $currentSlug = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');

        $others = array_values(array_filter($blogs, function ($blog) use ($currentSlug) {
            return trim($blog['link'], '/') !== $currentSlug;
        }));

        $recent = array_slice($others, 0, 7);
        $total = count($recent);

        foreach ($recent as $index => $blog):
        ?>
            <div>
                <a href="<?= $blog['link'] ?>">
                    <?= $blog['title'] ?>
                </a>

                <?php if ($index !== $total - 1): ?>
                    <div class="border-b border-[#B8B8B8] pt-2 pb-1"></div>
                <?php endif; ?>
            </div>

        <?php endforeach; ?>

    </div>
</div>