<?php
$pageTitle = 'Home';
require_once __DIR__ . '/inc/header.php';
?>

<div style="
    margin: 65px auto;
    text-align: center;
    max-width: 700px;
">


    <h1 style="
        font-size: 2.4rem;
        font-weight: 700;
        margin: 0;
        letter-spacing: 1.2px;
        background: linear-gradient(90deg, #ffffff, #a7d2ff);
        -webkit-background-clip: text;
        color: transparent;
        text-shadow: 0 0 8px rgba(255,255,255,0.07);
    ">
        Company Database Dashboard
    </h1>

    <p style="
        margin-top: 16px;
        font-size: 1.05rem;
        color: #b9bcc0;
        letter-spacing: 0.35px;
        line-height: 1.45;
    ">
        A clean and modern interface to manage all system data efficiently.
    </p>

    <div style="
        margin: 32px auto 0;
        width: 120px;
        height: 3px;
        background: linear-gradient(90deg, transparent, #73b3ff, transparent);
        border-radius: 3px;
        opacity: 0.9;
        filter: drop-shadow(0 0 6px rgba(110,168,255,0.35));
    "></div>

</div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
