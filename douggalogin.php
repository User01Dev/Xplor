<?php
// Start session at the VERY beginning
session_start();

// If user is not logged in, redirect to login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    // Destroy all session variables
    $_SESSION = array();
    
    // Destroy the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>XplorTN</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    <link rel="icon" href="logo.png" type="image/x-icon">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body {
      background: linear-gradient(to bottom, #ffffff, #f2f6ff);
      color: #0f2c3f;
      max-height: 95vh;
    }

    /* ================= HEADER ================= */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 25px 80px;
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
      color: #0f2c3f;
    }

    nav {
      display: flex;
      gap: 35px;
      align-items: center;
    }

    nav a {
      text-decoration: none;
      color: #0f2c3f;
      font-weight: 500;
      font-size: 15px;
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .signup-btn {
      background: #0f2c3f;
      color: white;
      padding: 10px 22px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-weight: 500;
    }

    .lang {
      font-weight: 500;
      cursor: pointer;
    }

    /* ================= HERO ================= */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px;
      margin-top: -60px;
    }

    .hero-text {
      max-width: 520px;
    }

    .hero-text small {
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: 600;
      color: #1c4e6b;
    }

    .hero-text h1 {
  font-size: 30px;
  line-height: 1.2;
  white-space: nowrap;      /* prevents line break */
  max-width: none;          /* no width restriction */
}
.hero-text h2 {
  font-size: 40px;
  line-height: 1.6;
        /* no width restriction */
}


    .hero-text p {
      color: #6b7280;
      font-size: 16px;
      margin-bottom: 30px;
      max-width: 420px;
    }

    .hero-text button {
      background: #0f2c3f;
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 25px;
      font-size: 15px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .hero-image {
      position: relative;
      width: 3000px;
    }

    .hero-image img {
      width: 100%;
      border-radius: 10px;
      margin-left: 70px;
      height: 100%;
    }
    /* ================= STATS ================= */
.stats {
  background: #ffffff;
  padding: 60px 80px;
  display: flex;
  justify-content: center;
  gap: 120px;
  text-align: center;
}

.stat-item img {
  width: 100px;
  margin-bottom: 15px;
}

.stat-item h3 {
  font-size: 32px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 5px;
}

.stat-item p {
  font-size: 20px;
  font-weight: 600;
  letter-spacing: 1px;
  color: #0f2c3f;
}
/* ================= MISSION ================= */
.mission {
  background: #e9f4f8;
  padding: 80px 80px 100px;
  text-align: center;
}

.mission h2 {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 15px;
}

.mission-desc {
  max-width: 650px;
  margin: 0 auto 60px;
  color: #374151;
  font-size: 16px;
  line-height: 1.6;
}

.mission-cards {
  display: flex;
  justify-content: center;
  gap: 40px;
}

.mission-card {
  background: #ffffff;
  width: 260px;
  padding: 60px 25px 35px;
  border-radius: 12px;
  box-shadow: 0 10px 20px rgba(0,0,0,0.08);
  position: relative;
}

.mission-icon {
  width: 70px;
  height: 70px;
  background: #ffffff;
  border-radius: 50%;
  position: absolute;
  top: -35px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 12px rgba(0,0,0,0.1);
}

.mission-icon img {
  width: 35px;
}

.mission-card h3 {
  margin-top: 15px;
  font-size: 18px;
  font-weight: 700;
}

.mission-card p {
  font-size: 14px;
  color: #4b5563;
  margin-top: 10px;
  line-height: 1.5;
}

    /* ================= FULL-WIDTH VIDEO ================= */
.video-section-full {
  width: 100%;
  height: 0;
  padding-bottom: 56.25%; /* 16:9 aspect ratio */
  position: relative;
  margin: 0px 0;
}

.video-section-full iframe {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border: none;
}
/* ================= SPLIT IMAGE-TEXT SECTION ================= */
.split-section {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: -80px;
  gap: 0;
  background: #ffffff;
}
.split-section img {
    margin-top: -0px;
   
}

.split-text {
  flex: 1;
  padding: 0 80px;
}

.split-text h2 {
  font-size: 35px;
  font-weight: 700;
  margin-bottom: 20px;
  line-height: 1.3;
  margin-left: 90px;
}
.split-textt h2 {
  font-size: 35px;
  font-weight: 700;
  margin-bottom: 20px;
  line-height: 1.3;
  margin-left: 190px;
}

.split-text p {
  font-size: 25px;
  color: #202020ff;
  line-height: 1.6;
  margin-bottom: 30px;
  max-width: 500px;
  margin-left: 90px;
}

.split-text button {
  background: none;
  border: 2px solid #0f2c3f;
  padding: 10px 25px;
  border-radius: 25px;
  width: 30%;
  font-weight: 500;
  cursor: pointer;
  color: #0f2c3f;
  transition: all 0.3s ease;
  margin-left: 90px;
}

.split-text button:hover {
  background: #0f2c3f;
  color: white;
}


/* ================= QUIZ SECTION ================= */
.quiz-section {
  position: relative;
  background-color: #063847; /* bleu foncé exact */
  padding: 140px 100px;
  min-height: 420px;
  overflow: hidden;
}

/* contenu */
.quiz-content {
  max-width: 520px;
  color: #ffffff;
}

/* date 05 / 08 */
.quiz-date {
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 1px;
  margin-bottom: 45px;
}

.quiz-date span {
  display: block;
}

/* texte principal */
.quiz-content h2 {
  font-size: 30px;
  font-weight: 500;
  line-height: 1.45;
  margin-bottom: 35px;
  margin-left: 190px;
}

/* bouton */
.quiz-btn {
  background: transparent;
  color: #ffffffff;
  border: 1.8px solid #ff2f8f;
  padding: 10px 26px;
  border-radius: 999px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s ease;
  margin-left: 600px;
}

.quiz-btn:hover {
  background: #ff2f8f;
  color: #ffffff;
}

/* ================= LIGNES DÉCORATIVES ================= */
.quiz-line {
  position: absolute;
  pointer-events: none;
}

/* ligne du haut (forme en boucle) */
.line-top {
  top: 25px;
  left: 50%;
  transform: translateX(-50%);
  width: 220px;
}

/* ligne centrale verticale */
.line-center {
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  height: 100%;
}
/* ================= QUIZ SECTION ================= */
.quiz-section {
margin-top: -4px;
  position: relative;
  background-color: #063847;
  padding: 120px 140px;
  min-height: 420px;
  overflow: hidden;
}

/* ================= CONTENT ================= */
.quiz-content {
  max-width: 520px;
  color: #ffffff;
  margin-left: 0px;
  margin-left: 10px;
}

/* ================= DATE ================= */
.quiz-date {
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 1px;
  margin-bottom: 40px;
}

.quiz-date span {
  display: block;
}

/* ================= TITLE ================= */
.quiz-content h2 {
  font-size: 30px;
  font-weight: 500;
  line-height: 1.45;
  margin-bottom: 30px;
  margin-left: 80px;
}

/* ================= BUTTON ================= */
.quiz-btn {
  background: transparent;
  color: #ffffff;
  border: 1.8px solid #ff2f8f;
  padding: 10px 28px;
  border-radius: 999px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-left: 400px;
}

.quiz-btn:hover {
  background: #ff2f8f;
  color: #ffffff;
}

/* ================= DECORATIVE LINES ================= */
.quiz-line {
  position: absolute;
  pointer-events: none;
}

/* Loop line */
.line-top {
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  width: 240px;
}

/* Vertical line */
.line-center {
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  height: 100%;
}
.quiz-date {
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 20px;
  font-weight: 600;
  letter-spacing: 1px;
  color: #ffffff;
  gap: 6px;
  margin-left: -600px;
}

.quiz-date .divider {
  width: 14px;
  height: 2px;
  background-color: #ffffff;
}

.quiz-date span {
  line-height: 1;
}
.quiz-datee {
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 20px;
  font-weight: 600;
  letter-spacing: 1px;
  color: #000000ff;
  gap: 6px;
  margin-left: -2500px;
  margin-top: 0;
  
}

.quiz-datee .divider {
  width: 14px;
  height: 2px;
  background-color: #000000ff;
}
.quiz-dateee .divider {
  width: 14px;
  height: 2px;
  background-color: #000000ff;
}

.quiz-datee span {
  line-height: 1;
}
.quiz-dateee span {
  line-height: 1;
}
.quiz-dateee .divider {
  width: 14px;
  height: 2px;
  background-color: #000000ff;
}

    /* ================= RIGHT TOP DECORATIVE LINES ================= */
.avis-lines-right {
  position: absolute;
  top: 55px;        /* matches screenshot */
  right: 75px;      /* matches screenshot */
  width: 120px;     /* adjust if your image is wider */
  z-index: 1;       /* behind cards */
  pointer-events: none;
}

.avis-lines-right img {
  width: 100%;
  height: auto;
  display: block;
}
/* ================= AVIS VISITEURS ================= */
.avis {
  background: #eaf6fa;
  padding: 90px 80px 110px;
  position: relative;
}

/* title */
.avis h2 {
  font-size: 35px;
  font-weight: 600;
  color: #0f2c3f;
  margin-bottom: 60px;
}

/* SHORT vertical pink line */
.avis-line {
  position: absolute;
  top: 0px;
  left: 50%;
  width: 2px;
  height: 160px;
  background: #ff2f8f;
  transform: translateX(-50%);
}

/* cards container */
.avis-cards {
  display: flex;
  gap: 35px;
  justify-content: center;
}

/* card */
.avis-card {
  width: 250px;
  background: #ffffff;
  border-radius: 12px;
  padding: 55px 25px 30px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  position: relative;
}

/* avatar */
.avis-avatar {
  position: absolute;
  top: -32px;
  left: 50%;
  transform: translateX(-50%);
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: #ffffff;
  box-shadow: 0 0 0 4px #eaf6fa;
  overflow: hidden;
  display: flex;
  align-items: center;
  justify-content: center;
}

.avis-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}



/* name */
.avis-card h3 {
  font-size: 15px;
  font-weight: 700;
  margin-bottom: 2px;
  text-align: center;
}

/* role */
.avis-card span {
  font-size: 12px;
  color: #8a94a6;
  display: block;          /* ensures it behaves like a line */
  text-align: center;
}


/* stars (LEFT aligned) */
.avis-stars {
  margin: 14px 0 10px;
  color: #f6b100;
  font-size: 13px;
}

/* text */
.avis-card p {
  font-size: 12.5px;
  line-height: 1.6;
  color: #4b5563;
  text-align: center;
}


/* button center */
.avis-btn {
  margin: 55px auto 0;
  display: block;
  padding: 7px 22px;
  border-radius: 999px;
  background-color: #ffffff;   /* white background */
  border: 1.5px solid #0f2c3f;
  color: #0f2c3f;
  font-size: 13px;
  cursor: pointer;
  width: 15%;
  height: 20%;
}
.avis-btn:hover {
  background-color: #0f2c3f;
  color: #ffffff; /* optional but recommended */
}


/* arrows bottom-right */
.avis-arrows {
  position: absolute;
  bottom: 120px;
  right: 80px;
  display: flex;
  gap: 50px;
}

.avis-arrow {
  width: 50px;
  height: 50px;
  background: #0f2c3f;
  border-radius: 8px;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

/* pagination bottom-left */
.avis-pagination {
  position: absolute;
  bottom: 40px;
  left: 80px;
  font-size: 13px;
  color: #0f2c3f;
  font-weight: 600;
}

/* zigzag decoration placeholder */
.avis-zigzag {
  position: absolute;
  top: 30px;
  right: 0px;
}
.avis-zigzagg {
  position: absolute;
  top: 90px;
  right: 0px;
}
.avis-zigzaggg {
  position: absolute;
  top: 150px;
  right: 0px;

}
/* ================= RIGHT TOP DECORATIVE LINES ================= */
.avis-lines-right {
  position: absolute;
  top: 55px;        /* matches screenshot */
  right: 75px;      /* matches screenshot */
  width: 120px;     /* adjust if your image is wider */
  z-index: 1;       /* behind cards */
  pointer-events: none;
}

.avis-lines-right img {
  width: 100%;
  height: auto;
  display: block;
}
/* ================= ARTICLE & GUIDE ================= */
.articles {
  background: #ffffff;
  padding: 100px 80px;
  position: relative;
}

/* header */
.articles-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 60px;
}

.articles-header h2 {
  font-size: 32px;
  font-weight: 600;
  color: #0f2c3f;
}

/* date (07 / 08) */
.articles-date {
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 14px;
  font-weight: 600;
  color: #0f2c3f;
}

.articles-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 4px 0;
}

/* cards */
.articles-cards {
  display: flex;
  gap: 35px;
  justify-content: center;
}

.article-card {
  width: 280px;
  background: #ffffff;
  border-radius: 14px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  overflow: hidden;
  padding-bottom: 25px;
}

.article-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

/* title */
.article-card h3 {
  font-size: 16px;
  font-weight: 600;
  color: #0f2c3f;
  padding: 18px 20px 15px;
}

/* button */
.article-card button {
  margin-left: 20px;
  padding: 6px 18px;
  border-radius: 999px;
  border: 1.5px solid #0f2c3f;
  background: transparent;
  color: #0f2c3f;
  font-size: 13px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.article-card button:hover {
  background: #0f2c3f;
  color: #ffffff;
}
/* ================= ARTICLE & GUIDE ================= */

.article-section {
  background: #ffffff;
  padding: 90px 80px 120px;
  position: relative;
}

/* Header */
.article-header {
  text-align: center;
  margin-bottom: 60px;
}

.article-header h2 {
  font-family: "Playfair Display", serif;
  font-size: 32px;
  font-weight: 600;
  color: #0f2c3f;
}

/* Cards container */
.article-cards {
  display: flex;
  justify-content: center;
  gap: 40px;
}

/* Card */
.article-card {
  width: 280px;
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 14px 35px rgba(15, 44, 63, 0.12);
  overflow: hidden;
  position: relative;
}

/* Image */
.article-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  display: block;
}

/* Title */
.article-card h3 {
  font-family: "Playfair Display", serif;
  font-size: 18px;
  font-weight: 600;
  color: #0f2c3f;
  padding: 18px 22px 14px;
  line-height: 1.35;
  text-transform: lowercase;
}

/* Button */
.article-card button {
  font-family: "Inter", sans-serif;
  margin: 0 0 22px 22px;
  padding: 6px 18px;
  border-radius: 999px;
  border: 1.5px solid #0f2c3f;
  background: transparent;
  color: #0f2c3f;
  font-size: 12.5px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  text-transform: lowercase;
}

.article-card button:hover {
  background: #0f2c3f;
  color: #ffffff;
}

/* Date (left side) */
.article-date {
  position: absolute;
  left: -45px;
  top: 80px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-family: "Inter", sans-serif;
  font-size: 14px;
  font-weight: 600;
  color: #0f2c3f;
}

.article-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 6px 0;
}
.article-card {
  position: relative;
    overflow: visible !important; /* FORCE visibility */

}

.articles-date {
  position: absolute;
  left: -70px;      /* VERY CLEAR left position */
  top: 60px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 16px;
  font-weight: 700;
  color: red;       /* DEBUG COLOR */
  z-index: 9999;    /* ABOVE EVERYTHING */
}


.articles-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 4px 0;
}


.article-item {
  position: relative;
  overflow: visible;
}

.articles-date {
  position: absolute;
  left: -60px;      /* visible outside */
  top: 110px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 14px;
  font-weight: 600;
  color: #0f2c3f;
  z-index: 10;
}

.articles-date .divider {
  width: 14px;
  height: 2px;
  background-color: #0f2c3f;
  margin: 4px 0;
}
.article-card {
  background: #fff;
  border-radius: 18px;
  padding: 20px;
  box-shadow: 0 20px 40px rgba(15, 44, 63, 0.08);
}
.articles {
  padding: 80px 0 100px;
}

.articles-title {
  margin-left: 120px; /* aligns with cards */
  font-size: 28px;
  font-weight: 600;
  color: #0f2c3f;
}
.articles-wrapper {
  display: flex;
  gap: 40px;
  margin-top: 40px;
  margin-left: 120px; /* KEY FIX */
}
.article-item {
  position: relative;
}
.articles-date {
  position: absolute;
  left: -45px;
  top: 80px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 14px;
  font-weight: 600;
  color: #0f2c3f;
}
.articles-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 4px 0;
}
.article-card {
  width: 320px;
  background: #ffffff;
  border-radius: 18px;
  padding: 20px;
  box-shadow: 0 20px 40px rgba(15, 44, 63, 0.08);
}
.article-card h3 {
  font-size: 18px;
  font-weight: 700;
  color: #023646;
  margin: 18px 0 14px;
  line-height: 1.4;
}
.article-card button {
  padding: 6px 16px;
  border-radius: 999px;
  border: 1.5px solid #0f2c3f;
  background: transparent;
  color: #0f2c3f;
  font-size: 12px;
  cursor: pointer;
}
.articles-wrapper {
  display: flex;
  gap: 40px;
  margin-top: 40px;
  margin-right: 160px;
}
.articles-wrapper {
  display: flex;
  gap: 40px;
  margin-top: 40px;
  margin-left: 250px; /* pushed right */
}
.articles-date {
  position: absolute;
  left: -55px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 14px;
  font-weight: 600;
  color: #0f2c3f;
}
.articles-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 4px 0;
}
.articles-date.first {
  top: 90px;
}

.articles-date.second {
  top: 300px; /* below the first card */
}
/* ===============================
   CONTACT SECTION
================================ */

.contact-section {

  position: relative;
  background: #eaf6fa;
  padding: 70px 120px;
  margin-top: 0px;
}

/* ===============================
   SMALL TITLE (contact)
================================ */

.contact-section .contact-label {
  font-family: serif;
  font-size: 20px;
  font-weight: 600;
  color: #023646;
  margin-bottom: 6px;
}

/* ===============================
   MAIN QUESTION TEXT
================================ */

.contact-section .contact-text {
  font-family: serif;
  font-size: 18px;
  font-weight: 500;
  line-height: 1.6;
  color: #023646;
  max-width: 720px;
}

/* ===============================
   PILL BUTTON (Entrer en contact)
================================ */

.contact-pill {
  position: absolute;
  top: 30px;
  left: 50%;
  transform: translateX(-50%);
  padding: 6px 18px;
  border-radius: 999px;
  border: 1.5px solid #ff3b7f;
  background: transparent;
  color: #ff3b7f;
  font-size: 12px;
  font-weight: 500;
}

/* ===============================
   RIGHT VERTICAL TEXT + ARROW
================================ */

.contact-vertical {
  position: absolute;
  right: 24px;
  top: 50%;
  transform: translateY(-50%);
  writing-mode: vertical-rl;
  text-orientation: mixed;
  font-size: 12px;
  font-weight: 500;
  color: #0f2c3f;
  display: flex;
  align-items: center;
  gap: 8px;
text-decoration: none;
}

/* arrow line */
.contact-vertical::before {
  content: "";
  display: block;
  width: 1px;
  height: 32px;
  background: #0f2c3f;
}
.contact-pill {
  position: absolute;
  top: 30px;
  left: 50%;
  transform: translateX(-50%);
  
  padding: 6px 18px;
  border-radius: 999px;

  border: 1.5px solid #ff3b7f;
  background: transparent;
  background-color: white;

  color: #ff3b7f;
  font-size: 12px;
  font-weight: 500;
  font-family: inherit;

  cursor: pointer;
  outline: none;
}

/* OPTIONAL – subtle hover (can remove if you want exact static look) */
.contact-pill:hover {
  background: #ff3b7f;
  color: #ffffff;
}
.footer {
  background: #063847;
  padding: 30px 80px;
}

.footer-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  color: #ffffff;
}

/* logo */
.footer-logo {
  display: flex;
  align-items: center;
  gap: 10px;
  font-weight: 700;
  font-size: 18px;
}

.footer-logo img {
  width: 28px;
}

/* links */
.footer-links,
.footer-contact {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.footer-links a,
.footer-contact a {
  color: #ffffff;
  text-decoration: none;
  font-size: 13px;
  opacity: 0.85;
}

.footer-links a:hover,
.footer-contact a:hover {
  opacity: 1;
}

/* info */
.footer-info {
  font-size: 13px;
  line-height: 1.6;
  opacity: 0.9;
}

/* social */
.footer-social {
  display: flex;
  gap: 15px;
  
}

.footer-social img {
  width: 30px;
  filter: brightness(0) invert(1);
  cursor: pointer;
}

.quiz-content .quiz-datee {
  max-width: 520px;
  color: #000000ff;
  margin-left: 0px;
  margin-left: -1700px;
  margin-top: 180px;
}

.split-section .split-imagee {
    margin-top: 90px;
    width: 60%;
    
    margin-left: 0;
    margin-right: 0px;
    padding-left: 350px;
   
}
.split-textt p {
  font-size: 20px;
  color: #202020ff;
  line-height: 1.6;
  margin-bottom: 30px;
  max-width: 500px;
  margin-left: 190px;
}
.quiz-content .quiz-dateee {
  max-width: 520px;
  color: #000000ff;
  margin-left: 0px;
  margin-left: -1400px;
  margin-top: -110px;
}
.quiz-dateee .divider {
  width: 14px;
  height: 2px;
  background-color: #000000ff;
}

.quiz-datee span {
  line-height: 1;
}
.quiz-dateee span {
  line-height: 1;
}
.quiz-dateee .divider {
  width: 14px;
  height: 2px;
  background-color: #000000ff;
}

.dougga .split-section{
    background-color: #DFEDF3;
}
/* ================= Histoire de Dougga ================= */

.dougga-history {
  display: flex;
  align-items: center;
  gap: 80px;
  padding: 90px 120px;
  background: #eaf6fa;
  position: relative;
}

/* date (03 / 08) */
.history-date {
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 18px;
  font-weight: 600;
  color: #0f2c3f;
  margin-top: -150px;
}

.history-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 6px 0;
}

/* text content */
.history-content {
  max-width: 520px;
}

.history-content h2 {
  font-size: 32px;
  font-weight: 700;
  margin-bottom: 20px;
}

.history-content p {
  font-size: 16px;
  line-height: 1.7;
  color: #374151;
}

/* timeline image (optional) */
.history-timeline {
  margin-top: 60px;
  max-width: 520px;
  margin-left: 150px;
}

/* right image */
.history-image img {
  max-width: 420px;
  height: auto;
  margin-left: 290px;
}
/* ================= ARTISANAT SECTION ================= */

.artisanat-section {
  position: relative;
  display: flex;
  align-items: center;
  gap: 90px;
  padding: 100px 120px;
  background: #ffffff;
}

/* zigzag decoration */
.artisanat-zigzag {
  position: absolute;
  top: 40px;
  left: 80px;
  display: flex;
  gap: 6px;
}

.artisanat-zigzag span {
  width: 36px;
  height: 10px;
  background: #0f2c3f;
  clip-path: polygon(0 0, 100% 0, 85% 100%, 15% 100%);
}

.artisanat-zigzag span:nth-child(2) {
  background: #1c6b8c;
}

.artisanat-zigzag span:nth-child(3) {
  background: #3ba1c5;
}

/* date 04 / 08 */
.artisanat-date {
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 14px;
  font-weight: 600;
  color: #0f2c3f;
}

.artisanat-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 6px 0;
}

/* text content */
.artisanat-content {
  max-width: 520px;
}

.artisanat-content h2 {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 20px;
}

.artisanat-content p {
  font-size: 15px;
  line-height: 1.7;
  color: #374151;
}

/* suivant link */
.artisanat-link {
  display: inline-block;
  margin-top: 50px;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 2px;
  color: #0f2c3f;
  text-decoration: none;
}

/* image */
.artisanat-image img {
  max-width: 420px;
  height: auto;
  display: block;
}
.artisanat-section {
  position: relative;
  background: #ffffff;
  padding: 100px 80px;
  overflow: hidden;
  font-family: "Helvetica Neue", Arial, sans-serif;
}

/* top-left decorative lines */
.decor-lines {
  position: absolute;
  top: 40px;
  left: 60px;
  display: flex;
  gap: 10px;
}

.decor-lines img {
  width: 150px;
  
  height: auto;
}

/* main layout */
.artisanat-container {
  max-width: 1300px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  column-gap: 80px;
}

/* LEFT SIDE */
.artisanat-left {
  position: relative;
  max-width: 520px;
}

/* 04 / 08 */
.step {
  position: absolute;
  left: -60px;
  top: 120px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-weight: 500;
  color: #0b2d4a;
}

.step .line {
  width: 1px;
  height: 30px;
  background: #0b2d4a;
  margin: 6px 0;
}

.artisanat-left h2 {
  font-size: 32px;
  font-weight: 600;
  color: #0b2d4a;
  margin-bottom: 20px;
}

.artisanat-left p {
  font-size: 15px;
  line-height: 1.9;
  color: #2f3e4e;
  margin-bottom: 50px;
}

/* SUIVANT */
.next {
  font-size: 12px;
  letter-spacing: 3px;
  text-decoration: none;
  color: #0b2d4a;
}

/* RIGHT SIDE IMAGE */
.artisanat-right {
  display: flex;
  justify-content: flex-end;
}

.artisanat-right img {
  width: 100%;
  max-width: 520px;
  height: auto;
  object-fit: cover;
}
.decor-lines {
  position: absolute;
  top: 40px;      /* adjust if needed */
  left: 40px;
  z-index: 5;
}

.decor-lines img {
  display: block;
  width: 120px;   /* match your image size */
  height: auto;
  margin-bottom: -6px; /* 🔥 THIS creates the tight stacked look */
}
.decor-lines {
  position: absolute;
  top: 40px;
  left: 40px;
  z-index: 5;
}

.zigzag {
  margin-bottom: 6px;
}

.zigzag img {
  display: block;
  width: 120px;
  height: auto;
  margin-bottom: -10px; /* creates the tight double-line look */
}
/* ===== SECTION ===== */
.artisanat-section {
  position: relative;
  width: 100%;
  min-height: 100vh;
  background: #ffffff;
  overflow: visible;
  padding: 80px 120px;
}

/* ===== DECOR ZIGZAG LINES ===== */
.decor-lines {
  position: absolute;
  top: 40px;
  left: 40px;
  z-index: 1000;
  pointer-events: none;
}

.decor-lines img {
  display: block;
  width: 120px;
  height: auto;
  margin-bottom: -12px; /* THIS creates the stacked double-line look */
}

/* ===== CONTENT LAYOUT ===== */
.artisanat-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: center;
  gap: 80px;
}

/* ===== LEFT TEXT ===== */
.artisanat-text h2 {
  font-size: 42px;
  font-weight: 700;
  color: #0b2a4a;
  margin-bottom: 20px;
  margin-left: 150px;
}

.artisanat-text p {
  font-size: 16px;
  line-height: 1.8;
  color: #4a4a4a;
  max-width: 520px;
  margin-left: 150px;
}

/* ===== COUNTER ===== */
.artisanat-counter {
  margin-top: 60px;
  font-size: 14px;
  color: #0b2a4a;
  margin-top: -150px;
}

.artisanat-counter span {
  display: block;
}

.artisanat-counter .line {
  width: 20px;
  height: 2px;
  background: #0b2a4a;
  
}

/* ===== NEXT LINK ===== */
.artisanat-next {
  margin-top: 140px;
  font-size: 14px;
  font-weight: 20px;
  letter-spacing: 3px;
  color: #023646;
  margin-left: 450px;
}
.artisanat-section {
  position: relative;
  min-height: 100vh; /* full screen height */
}

/* ===== RIGHT IMAGE ===== */
.artisanat-image img {
  width: 100%;
  max-width: 520px;
  margin-top: -100px;
  height: auto;
  display: block;
  margin-left: 180px; /* moves image LEFT */
}
.artisanat-image {
  height: 100%;
}


.decor-lines img {
  display: block;      /* forces each image on its own line */
  width: 120px;
  height: auto;
  margin-bottom: -30px;  /* space between the two lines */
  margin-left: -45px;
}

.decor-lines {
  display: flex;
  flex-direction: column;
}
.artisanat-image {
  height: 100%;
}

.artisanat-image img {
  width: 100%;
  height: 150%;
  object-fit: cover;    /* TOP → BOTTOM FILL */
  display: block;
  margin-top: -120px;
  margin-left: 193px;
}
/* ================= INFORMATION PRATIQUE ================= */

.info-section {
  position: relative;
  background: #eaf6fa;
  padding: 90px 120px 120px;
}

/* title */
.info-title {
  font-size: 34px;
  font-weight: 600;
  color: #0f2c3f;
  margin-left: 80px;
  margin-bottom: 60px;
}

/* date (05 / 08) */
.info-date {
  position: absolute;
  left: 60px;
  top: 120px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #0f2c3f;
}

.info-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 6px 0;
}
.info-datee {
  position: absolute;
  left: 60px;
  top: 450px;
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #0f2c3f;
}

.info-datee .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 6px 0;
}

/* layout */
.info-layout {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 60px;
  align-items: start;
  margin-left: 80px;
}

/* left cards */
.info-cards {
  display: flex;
  flex-direction: column;
  gap: 30px;
}

.info-card {
  background: #ffffff;
  border-radius: 12px;
  padding: 26px 28px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.info-card h3 {
  font-size: 16px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 12px;
}

.info-card p,
.info-card li {
  font-size: 14px;
  line-height: 1.7;
  color: #374151;
}

.info-card ul {
  padding-left: 18px;
}

/* right image card */
.info-image-card {
  background: #ffffff;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.info-image-card img {
  width: 100%;
  height: 500px;
  object-fit: cover;
  display: block;
}

.info-image-text {
  padding: 20px 22px 26px;
}

.info-image-text h4 {
  font-size: 30px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 6px;
}

.info-image-text p {
  font-size: 13px;
  color: #6b7280;
}
/* ================= GALLERY SECTION ================= */

.gallery-section {
  position: relative;
  background: #ffffff;
  padding: 120px 0 100px;
  overflow: hidden;
}

/* wrapper */
.gallery-wrapper {
  position: relative;
  width: 100%;
  height: 420px;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* common item */
.gallery-item {
  position: absolute;
  transition: all 0.4s ease;
}

.gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  border-radius: 4px;
  box-shadow: 0 12px 30px rgba(0,0,0,0.25);
}

/* main image */
.gallery-item.main {
  width: 620px;
  height: 360px;
  z-index: 5;
}

/* side images */
.gallery-item.small {
  width: 300px;
  height: 200px;
  opacity: 0.9;
}

/* LEFT POSITIONS */
.gallery-item.left-1 {
  transform: translateX(-360px) scale(0.9);
  z-index: 3;
}

.gallery-item.left-2 {
  transform: translateX(-520px) scale(0.85);
  z-index: 2;
}

/* RIGHT POSITIONS */
.gallery-item.right-1 {
  transform: translateX(360px) scale(0.9);
  z-index: 3;
}

.gallery-item.right-2 {
  transform: translateX(520px) scale(0.85);
  z-index: 2;
}

/* ================= CONTROLS ================= */

.gallery-controls {
  position: absolute;
  bottom: 40px;
  right: 120px;
  display: flex;
  gap: 16px;
}

.gallery-controls button {
  width: 44px;
  height: 44px;
  border: none;
  border-radius: 8px;
  background: #0b2a4a;
  color: #ffffff;
  font-size: 22px;
  cursor: pointer;
}

.gallery-controls button:hover {
  background: #123d68;
}
.gallery-section {
  padding: 120px 0;
  background: #fff;
  overflow: hidden;
}

.gallery-wrapper {
  position: relative;
  height: 420px;
  display: flex;
  justify-content: center;
  align-items: center;
}

.gallery-item {
  position: absolute;
  transition: all 0.6s ease;
}

.gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  box-shadow: 0 12px 30px rgba(0,0,0,0.25);
  border-radius: 4px;
}

/* STATES */
.pos-0 { transform: translateX(-520px) scale(0.85); z-index: 1; width: 300px; height: 200px; opacity: .7; }
.pos-1 { transform: translateX(-360px) scale(0.9);  z-index: 2; width: 300px; height: 200px; opacity: .9; }
.pos-2 { transform: translateX(0)      scale(1);    z-index: 5; width: 620px; height: 360px; opacity: 1; }
.pos-3 { transform: translateX(360px)  scale(0.9);  z-index: 2; width: 300px; height: 200px; opacity: .9; }
.pos-4 { transform: translateX(520px)  scale(0.85); z-index: 1; width: 300px; height: 200px; opacity: .7; }

/* CONTROLS */
.gallery-controls {
  position: absolute;
  right: 120px;
  bottom: 40px;
  display: flex;
  gap: 16px;
}

.gallery-controls button {
  width: 44px;
  height: 44px;
  background: #0b2a4a;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 22px;
  cursor: pointer;
}
.main-nav {
  display: flex;
  gap: 30px;
  align-items: center;
}

/* Dropdown container */
.dropdown {
  position: relative;
}

/* Main link */
.dropdown-toggle {
  text-decoration: none;
  color: #0f2c3f;
  font-weight: 500;
  cursor: pointer;
}

/* Hidden menu */
.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  background: white;
  min-width: 180px;
  padding: 10px 0;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
  border-radius: 6px;
  display: none;
  z-index: 1000;
}

/* Dropdown links */
.dropdown-menu a {
  display: block;
  padding: 10px 18px;
  color: #0f2c3f;
  text-decoration: none;
  font-size: 14px;
}

.dropdown-menu a:hover {
  background: #f0f6ff;
}

/* Show on hover */
.dropdown:hover .dropdown-menu {
  display: block;
}
.logo {
  display: flex;
  align-items: center;
  gap: 8px; /* espace entre l’image et le texte */
}

.logo img {
  height: 32px; /* ajuste si besoin */
  width: auto;
}

.logo span {
  font-size: 18px;
  font-weight: 600;
  color: #0f2c3f;
}
.aa{
  text-decoration: none;
  color: #023646;
}
.sss{
  color: white;
  text-decoration: none;
}
  nav {
      display: flex;
      gap: 35px;
      align-items: center;
    }

    nav a {
      text-decoration: none;
      color: #0f2c3f;
      font-weight: 500;
      font-size: 15px;
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .signup-btn, .user-menu-btn, .logout-btn {
      background: #0f2c3f;
      color: white;
      padding: 10px 22px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
    }

    .user-menu-btn:hover, .logout-btn:hover {
      background: #1c4e6b;
      transform: translateY(-2px);
    }

    .logout-btn {
      background: #ff3b7f;
    }

    .logout-btn:hover {
      background: #ff2f8f;
    }

    .user-menu {
      position: relative;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .user-avatar {
      width: 35px;
      height: 35px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 14px;
    }

    .user-name {
      font-weight: 600;
      color: #0f2c3f;
    }

    .lang {
      font-weight: 500;
      cursor: pointer;
    }

    /* Dropdown menu for user */
    .user-dropdown {
      position: absolute;
      top: 100%;
      right: 0;
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      padding: 10px 0;
      min-width: 180px;
      z-index: 1000;
      display: none;
      margin-top: 10px;
    }

    .user-menu:hover .user-dropdown {
      display: block;
    }

    .user-dropdown a {
      display: block;
      padding: 10px 20px;
      color: #0f2c3f;
      text-decoration: none;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .user-dropdown a:hover {
      background: #f2f6ff;
      color: #1c4e6b;
    }

    .user-dropdown .divider {
      height: 1px;
      background: #e0e0e0;
      margin: 8px 0;
    }
  </style>
</head>

<body>
<!-- HEADER -->
  <header id="header">
     <div class="logo">
    <img src="logo.png" alt="XplorTN">
    <span><a href="acceuillogin.php" class="aa">Xplor</a></span>
  </div>

   <nav class="main-nav">
  <div class="nav-item dropdown">
    <a href="#" class="dropdown-toggle">
      Sites et Monuments ▼
    </a>

    <div class="dropdown-menu">
      <a href="douggalogin.php">Dougga</a>
      <a href="kairouanlogin.php">Kairouan</a>
      <a href="matmatalogin.php">Matmata</a>
    </div>
  </div>

  <a href="galerielogin.php">Galerie</a>
  <a href="#">Défis et jeux ▼</a>
  <a href="contactlogin.php">Contact</a>
</nav>


   <div class="header-right">
    <div class="user-menu">
      <div class="user-avatar">
        <?php echo strtoupper(substr($_SESSION['first_name'], 0, 1)); ?>
      </div>
      <span class="user-name"><?php echo htmlspecialchars($_SESSION['first_name']); ?></span>
      <div class="user-dropdown">
        
        
        <div class="divider"></div>
        <a href="?logout=1" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </div>
      <div class="lang">FR ▼</div>
    </div>
  </header>

  <!-- HERO -->
  
  <section class="hero">
    <div class="hero-text">
        <h1><small>Dougga</small></h1>
      
      <h2>La cité antique la mieux préservée de Tunisie</h2><br>
      <p>
       Ancienne ville numide puis romaine, Dougga offre un témoignage exceptionnel de la vie urbaine antique, classée au patrimoine mondial de l’UNESCO.
      </p>
      <button>
        Explorer maintenant →
      </button>
    </div>

    <div class="hero-image">
      
      <img src="headerimage.png" alt="Tunisie" />
      <div class="circle"></div>
    </div>
  </section>
  <section class="split-section">
  <div class="split-text">
    <h2>situation et site</h2>
    <p>
     Le site de Dougga est situé dans le nord-ouest de la Tunisie, près de la ville de Téboursouk, sur une colline dominant une vaste plaine agricole. Sa position stratégique lui permettait de contrôler les routes régionales et de bénéficier d’un environnement naturel favorable, marqué par des terres fertiles et des sources d’eau. Cette situation géographique a largement contribué au développement et à l’importance historique de Dougga à travers les différentes périodes.
    </p>
    
  </div>
  <div class="split-image">
    <img src="dogga.png" alt="Tunisie" />
  </div>
  <div class="quiz-content">
    <div class="quiz-datee">
  <span class="top">02</span>
  <span class="divider"></span>
  <span class="bottom">08</span>
</div>
</section>
</section >
<section class="dougga-history">
  <div class="history-date">
    <span>03</span>
    <span class="divider"></span>
    <span>08</span>
  </div>

  <div class="history-content">
    <h2>Histoire de Dougga</h2>
    <p>
     Dougga, située dans le nord-ouest de la Tunisie près de Téboursouk, est une ancienne cité qui remonte à l’époque numide, vers le IVᵉ siècle avant J.-C.. À l’origine, elle était une ville berbère (numide), bâtie sur une colline stratégique offrant une vue dominante sur les plaines environnantes.
    </p>

    <!-- Optional timeline image -->
    <img src="d1d1d1.png" alt="timeline" class="history-timeline">
  </div>

  <div class="history-image">
    <!-- YOU will replace this image -->
    <img src="dddd.png" alt="Dougga map">
  </div>
</section>
<section class="artisanat-section">
  <div class="decor-lines">
    <img src="vector 22.png" alt=""><br>
    <img src="vector 22.png" alt="">
  </div>

  <div class="artisanat-container">
    <div class="artisanat-text">
      <h2>Artisanat</h2>
      <p>L’artisanat à Dougga reflète le savoir-faire des civilisations numide et romaine, à travers la poterie, la pierre, les mosaïques et les objets du quotidien, témoignant de la richesse culturelle de la cité.Ces activités répondaient aux besoins des habitants et participaient à l’économie locale.Aujourd’hui, les vestiges artisanaux constituent une source précieuse pour comprendre la vie quotidienne à Dougga.</p>

      <div class="artisanat-counter">
        <span>04</span>
        <div class="line"></div>
        <span>08</span>
      </div>

      <div class="artisanat-next"><b>SUIVANT</b></div>
    </div>

    <div class="artisanat-image">
      <img src="pp1.png" alt="">
    </div>
  </div>
</section>

<section class="info-section">

  <!-- LEFT DATE -->
  <div class="info-date">
    <span>05</span>
    <span class="divider"></span>
    <span>08</span>
  </div>

  <h2 class="info-title">information pratique</h2>

  <div class="info-layout">

    <!-- LEFT CARDS -->
    <div class="info-cards">

      <div class="info-card">
        <h3>Comment s’y rendre ?</h3>
        <p>
         on peut partir de Tunis en voiture en direction de Téboursouk (environ 110 km). Le trajet se fait par l’autoroute puis les routes nationales menant vers le nord-ouest du pays. Une fois à Téboursouk, Dougga se trouve à quelques kilomètres, avec une route clairement indiquée jusqu’au site archéologique. Il est également possible de s’y rendre en transport collectif jusqu’à Téboursouk, puis de continuer en taxi local jusqu’au site.
        </p>
      </div>

      <div class="info-card">
        <h3>Que faire à dougga ?</h3>
        <ul>
          <li>Visiter le théâtre romain et admirer son état de conservation</li>
          <li>Découvrir le Capitole, le forum et les temples antiques</li>
          <li>Explorer les thermes et les quartiers résidentiels</li>
          <li>Profiter des panoramas sur les plaines et les collines alentours</li>
          <li>
Prendre des photos du site et de ses monuments</li>
<li>Apprendre l’histoire numide et romaine de Dougga</li>

        </ul>
      </div>

    </div>

    <!-- RIGHT IMAGE CARD -->
    <div class="info-image-card">
      <img src="imm.png" alt="">
      <div class="info-image-text">
        <h4>Travel Stories For Now and the Future</h4>
        <p>Stories | Tips</p><br>
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna</p>
      </div>
    </div>

  </div>
   <div class="info-datee">
    <span>06</span>
    <span class="divider"></span>
    <span>08</span>
  </div>
</section>
<section class="gallery-section">

  <div class="gallery-wrapper" id="gallery">

    <div class="gallery-item">
      <img src="2.png" alt="">
    </div>
    <div class="gallery-item">
      <img src="5.png" alt="">
    </div>
    <div class="gallery-item">
      <img src="1.png" alt="">
    </div>
    <div class="gallery-item">
      <img src="4.png" alt="">
    </div>
    <div class="gallery-item">
      <img src="2.png" alt="">
    </div>

  </div>

  <div class="gallery-controls">
    <button id="prev">‹</button>
    <button id="next">›</button>
  </div>

</section>

<script>
  const items = document.querySelectorAll('.gallery-item');
  let positions = [0, 1, 2, 3, 4];

  function render() {
    items.forEach((item, i) => {
      item.className = 'gallery-item pos-' + positions[i];
    });
  }

  document.getElementById('next').onclick = () => {
    positions.push(positions.shift());
    render();
  };

  document.getElementById('prev').onclick = () => {
    positions.unshift(positions.pop());
    render();
  };

  render();
</script>
<section class="contact-section">
  <button class="contact-pill">Entrer en contact</button>


  <div class="contact-label">contact</div>
  <div class="contact-text">
    Avez-vous des questions ? Ou peut-être un besoin professionnel ?
  </div>

  <a href="#header" class="contact-vertical">
  Retour en haut
</a>
</section>

<footer class="footer">
  <div class="footer-container">

    <!-- Logo -->
    <div class="footer-logo">
      <img src="logo2.png" alt="XplorTn">
      <span>XplorTn</span>
    </div>

    <!-- Links -->
    <div class="footer-links">
      <a href="#">Plan du site</a>
      <a href="#">Mentions légales</a>
      <a href="#">Cookies</a>
    </div>

    <!-- Contact -->
    <div class="footer-contact">
      <a href="#">Contact</a>
      <a href="#">Aide</a>
    </div>

    <!-- Info -->
    <div class="footer-info">
      <p>+216 80 100 196</p>
      <p>xplortn@gmail.com</p>
    </div>

    <!-- Social -->
    <div class="footer-social">
      <a href="#"><img src="facebook.png" alt="Facebook"></a>
      <a href="#"><img src="insta.png" alt="Instagram"></a>
      <a href="#"><img src="whats.png" alt="Whatsapp"></a>
    </div>

  </div>
</footer>

</body>