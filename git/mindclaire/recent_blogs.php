<?php
// Keep newest posts first, with at least six entries so the active post can be excluded.
$recentBlogPosts = [
    'what-is-dbt-teens-emotional-regulation' => 'What Is DBT? How Dialectical Behavior Therapy Helps Teens With Big Emotions',
    'holiday-tips-kids-anxiety-adhd-autism' => "Surviving the Holidays: A Parent's Guide for Kids With Anxiety, ADHD, or Autism",
    'glp-1-mental-health-psychiatric-side-effects' => 'When Food Noise Goes Quiet: What GLP-1 Drugs Do to Mood, Motivation, and Metabolism',
    'brain-fog-or-adhd-midlife-focus-problems' => "Brain Fog or ADHD? A Psychiatrist's Guide to Midlife Focus Problems",
    'ai-anxiety-mental-health-guide' => 'Worried About AI? When Concern Becomes a Mental Health Issue',
    'prediction-before-presentation-mental-health' => "Prediction Before Presentation: What AI Can Already Do for Mental Health, and Where It's Still Earning Trust",
    'what-happens-in-the-brain-when-you-watch-just-one-more-short-video' => 'What Happens in the Brain When You Watch “Just One More” Short Video',
    'the-question-we-are-not-asking-our-kids' => "The Question We're Not Asking Our Kids",
    'iit-2026-global-conference' => 'IIT 2026 Global Conference Innovate. Ignite. Thrive.',
    'autism-causes-what-we-know-what-we-dont' => 'Autism’s Causes: What We Know, What We Don’t, and What Helps Families Now',
];

$activeBlogSlug = pathinfo($_SERVER['SCRIPT_FILENAME'] ?? '', PATHINFO_FILENAME);
unset($recentBlogPosts[$activeBlogSlug]);
$recentBlogPosts = array_slice($recentBlogPosts, 0, 5, true);
?>

<div class="blog-right">
    <h1>Recent Posts</h1>
    <div class="recent-link-box">
        <?php foreach ($recentBlogPosts as $recentBlogSlug => $recentBlogTitle): ?>
            <a href="<?= htmlspecialchars($recentBlogSlug, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($recentBlogTitle, ENT_QUOTES, 'UTF-8') ?>
            </a>
            <br><br>
        <?php endforeach; ?>
    </div>
</div>
