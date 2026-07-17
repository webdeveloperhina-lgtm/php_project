<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

if (!isset($_GET['id'])) {
    echo "ID missing";
    exit;
}

$id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM blog_posts WHERE id=$id");

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Blog not found";
    exit;
}

$row = mysqli_fetch_assoc($result);

function renderBlogContent($content)
{
    $content = trim((string) $content);
    if ($content === '') {
        return '';
    }

    $lines = preg_split('/\R/', $content);
    $html = '';
    $paragraph = [];
    $inUl = false;
    $inOl = false;

    $flushParagraph = function () use (&$paragraph, &$html) {
        if (!empty($paragraph)) {
            $html .= '<p>' . implode('<br>', $paragraph) . '</p>';
            $paragraph = [];
        }
    };

    $closeLists = function () use (&$inUl, &$inOl, &$html) {
        if ($inUl) {
            $html .= '</ul>';
            $inUl = false;
        }
        if ($inOl) {
            $html .= '</ol>';
            $inOl = false;
        }
    };

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '') {
            $flushParagraph();
            $closeLists();
            continue;
        }

        if (preg_match('/^\d+[\.\)]\s+(.+)$/', $line, $matches)) {
            $flushParagraph();
            if (!$inOl) {
                if ($inUl) {
                    $html .= '</ul>';
                    $inUl = false;
                }
                $html .= '<ol class="article-list article-list-ordered">';
                $inOl = true;
            }
            $html .= '<li>' . htmlspecialchars($matches[1], ENT_QUOTES, 'UTF-8') . '</li>';
            continue;
        }

        if (preg_match('/^[-*•]\s+(.+)$/u', $line, $matches)) {
            $flushParagraph();
            if (!$inUl) {
                if ($inOl) {
                    $html .= '</ol>';
                    $inOl = false;
                }
                $html .= '<ul class="article-list">';
                $inUl = true;
            }
            $html .= '<li>' . htmlspecialchars($matches[1], ENT_QUOTES, 'UTF-8') . '</li>';
            continue;
        }

        $closeLists();
        $paragraph[] = htmlspecialchars($line, ENT_QUOTES, 'UTF-8');
    }

    $flushParagraph();
    $closeLists();

    return $html;
}

$wordCount = str_word_count(strip_tags((string) $row['content']));
$readTime = max(1, (int) ceil($wordCount / 180));
?>

<?php include "header.php"; ?>

<!-- Hero / Breadcrumb Section (same style as blog2.php) -->
<div class="rs-breadcrumbs innerbg10 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="breadcrumbs-inner text-center">
            <h1 class="breadcrumbs-title white-color"><?php echo htmlspecialchars($row['title']); ?></h1>
            <ul class="breadcrumbs-meta">
                <li><a href="index.php">Home</a></li>
                <li><a href="blog2.php">Blog</a></li>
                <li>Blog Details</li>
            </ul>
        </div>
    </div>
</div>

<style>
.blog-detail-section {
    background:
        radial-gradient(circle at 12% 20%, rgba(194, 157, 89, 0.12), transparent 36%),
        radial-gradient(circle at 88% 8%, rgba(0, 30, 60, 0.08), transparent 34%),
        #f4f5f7;
    padding: 60px 0 110px;
}

.blog-detail-card {
    width: 100%;
    max-width: 100%;
    margin: 0;
    background: transparent;
    border: 0;
    border-radius: 0;
    overflow: visible;
    box-shadow: none;
}

.blog-detail-image {
    width: 100%;
    max-height: 620px;
    object-fit: cover;
    display: block;
    border-radius: 16px 16px 0 0;
}

.blog-detail-content {
    max-width: 1050px;
    margin: -70px auto 0;
    padding: 42px 64px 48px;
    background: linear-gradient(180deg, #ffffff 0%, #fbfbfb 100%);
    border-radius: 14px;
    border: 1px solid #ececec;
    box-shadow: 0 18px 45px rgba(21, 25, 34, 0.09);
    position: relative;
    z-index: 2;
}

.blog-detail-title {
    font-family: "Georgia", "Times New Roman", serif;
    font-size: 38px;
    line-height: 1.25;
    color: #11131a;
    margin-bottom: 14px;
    font-weight: 700;
}

.blog-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 28px;
}

.blog-meta span {
    display: inline-block;
    padding: 7px 14px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: #7c6640;
    background: #f7efdf;
    border: 1px solid #ecd9b2;
    border-radius: 999px;
}

.blog-detail-body {
    color: #2f3338;
    font-family: "Segoe UI", Tahoma, sans-serif;
    font-size: 18px;
    line-height: 1.92;
    word-wrap: break-word;
    letter-spacing: 0.1px;
}

.blog-detail-body p {
    margin-bottom: 22px;
}

.blog-detail-body p:first-child::first-letter {
    font-family: "Georgia", "Times New Roman", serif;
    font-size: 56px;
    line-height: 1;
    font-weight: 700;
    color: #1a1d24;
    float: left;
    margin-right: 11px;
    margin-top: 6px;
}

.article-list {
    margin: 8px 0 24px;
    padding-left: 22px;
}

.article-list li {
    margin-bottom: 12px;
    line-height: 1.75;
}

.blog-detail-body strong,
.blog-detail-body b {
    color: #111;
    font-weight: 700;
}

.blog-detail-body em {
    color: #555;
    font-style: italic;
}

.blog-back-btn {
    display: inline-block;
    margin-top: 18px;
    padding: 11px 22px;
    background: #c29d59;
    color: #fff !important;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.3s ease;
}

.blog-back-btn:hover {
    background: #111;
    color: #fff !important;
}

@media (max-width: 768px) {
    .blog-detail-section {
        padding: 50px 0 80px;
    }

    .blog-detail-image {
        max-height: 320px;
        border-radius: 10px 10px 0 0;
    }

    .blog-detail-content {
        margin-top: -28px;
        padding: 24px 20px 28px;
        border-radius: 10px;
    }

    .blog-detail-title {
        font-size: 26px;
    }

    .blog-detail-body {
        font-size: 16px;
        line-height: 1.82;
    }

    .blog-detail-body p:first-child::first-letter {
        font-size: 38px;
        margin-top: 5px;
    }
}
</style>

<div class="blog-detail-section">
    <div class="container">
        <div class="blog-detail-card">
            <?php if (!empty($row['image'])) { ?>
                <img class="blog-detail-image" src="admin/uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Blog image">
            <?php } ?>

            <div class="blog-detail-content">
                <h2 class="blog-detail-title"><?php echo htmlspecialchars($row['title']); ?></h2>
                <div class="blog-meta">
                    <span>Legal Insights</span>
                    <span><?php echo $wordCount; ?> Words</span>
                    <span><?php echo $readTime; ?> Min Read</span>
                </div>

                <div class="blog-detail-body">
                    <?php echo renderBlogContent($row['content']); ?>
                </div>

                <a href="blog2.php" class="blog-back-btn">Back To Blog</a>
            </div>
        </div>
    </div>
</div>

<!-- Header preloader hide and theme scripts -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/rsmenu-main.js"></script>
<script src="js/wow.min.js"></script>
<script>
  if (typeof WOW === 'function') { new WOW().init(); }
</script>
<script src="js/main.js"></script>

<?php include "footer.php"; ?>
