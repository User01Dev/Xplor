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
      max-height: 83vh;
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
/* ================= LE NORD TUNISIEN ================= */

.region-section {
  background: #ffffff;
  padding: 100px 120px;
}

.region-container {
  display: flex;
  align-items: center;
  gap: 80px;
}

/* IMAGE */
.region-image {
  position: relative;
  flex: 1;
}

.region-image img {
  width: 100%;
  max-width: 520px;
  border-radius: 6px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

/* credit label */
.photo-credit {
  position: absolute;
  bottom: 12px;
  left: 12px;
  background: rgba(15, 44, 63, 0.9);
  color: #ffffff;
  font-size: 12px;
  padding: 4px 10px;
  border-radius: 4px;
}

/* TEXT */
.region-text {
  flex: 1;
}

.region-text h2 {
  font-size: 32px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 20px;
}

.region-text p {
  font-size: 16px;
  line-height: 1.8;
  color: #374151;
  max-width: 520px;
}

.region-section {
  background: #ffffff;
  padding: 100px 120px;
}

.region-container {
  display: flex;
  align-items: center;
  gap: 80px;
  position: relative;
}

/* alternate layout */
.region-section.alt .region-container {
  flex-direction: row;
}

/* DATE */
.region-date {
  position: absolute;
  left: -60px;
  top: 50%;
  transform: translateY(-50%);
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #0f2c3f;
}

.region-date .divider {
  width: 14px;
  height: 2px;
  background: #0f2c3f;
  margin: 6px 0;
}

/* TEXT */
.region-text {
  flex: 1;
  max-width: 520px;
}

.region-text h2 {
  font-size: 32px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 20px;
}

.region-text p {
  font-size: 16px;
  line-height: 1.8;
  color: #374151;
}

/* IMAGE */
.region-image {
  flex: 1;
}

.region-image img {
  width: 100%;
  max-width: 600px;
  border-radius: 6px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
/* ================= LE SUD TUNISIEN ================= */

.region-section.sud {
  background: #ffffff;
  padding: 100px 120px 80px;
}

.region-section.sud .region-container {
  display: flex;
  align-items: center;
  gap: 80px;
}

/* IMAGE + SLIDER STYLE */
.region-section.sud .region-image {
  position: relative;
  flex: 1;
}

.region-section.sud .region-image img {
  width: 100%;
  max-width: 560px;
  border-radius: 6px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.18);
}

/* dots */
.slider-dots {
  position: absolute;
  bottom: 14px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 6px;
}

.slider-dots span {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: rgba(255,255,255,0.6);
}

.slider-dots span.active {
  background: #ffffff;
}

/* TEXT */
.region-section.sud .region-text {
  flex: 1;
  max-width: 520px;
}

.region-section.sud h2 {
  font-size: 32px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 20px;
}

.region-section.sud p {
  font-size: 16px;
  line-height: 1.8;
  color: #374151;
}

/* ================= STORY BLOCK ================= */

.region-story {
  text-align: center;
  margin-top: 90px;
}

.region-story h3 {
  font-size: 22px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 12px;
}

.region-story p {
  font-size: 14px;
  color: #6b7280;
  max-width: 620px;
  margin: 0 auto;
  line-height: 1.6;
}
/* ================= EXPLORE CTA ================= */

.explore-cta {
  position: relative;
  background: #063847;
  padding: 120px 0;
  text-align: center;
  overflow: hidden;
}

/* DATE 05 / 08 */
.cta-date {
  position: absolute;
  left: 80px;
  top: 50%;
  transform: translateY(-50%);
  display: flex;
  flex-direction: column;
  align-items: center;
  font-size: 14px;
  font-weight: 600;
  color: #ffffff;
}

.cta-date .divider {
  width: 14px;
  height: 2px;
  background: #ffffff;
  margin: 6px 0;
}

/* CONTENT */
.cta-content h2 {
  font-size: 26px;
  font-weight: 600;
  color: #ffffff;
  margin-bottom: 30px;
}

/* BUTTON */
.cta-btn {
  background: #ffffff;
  color: #063847;
  border: none;
  padding: 10px 26px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 1.5px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.cta-btn:hover {
  background: transparent;
  color: #ffffff;
  border: 1.5px solid #ffffff;
}

.auto-slider img {
  transition: opacity 0.2s ease-in-out;
}
.contact-section {
  display: flex;
  gap: 80px;
  padding: 100px 120px;
  background: linear-gradient(to bottom, #ffffff, #eef4ff);
}

/* LEFT */
.contact-left h2 {
  font-size: 28px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 40px;
}

.contact-form {
  max-width: 480px;
}

.contact-form .row {
  display: flex;
  gap: 20px;
}

.contact-form input,
.contact-form textarea {
  width: 100%;
  border: none;
  border-bottom: 1px solid #0f2c3f;
  padding: 10px 5px;
  font-size: 14px;
  background: transparent;
  outline: none;
  margin-bottom: 30px;
}

.contact-form textarea {
  resize: none;
  height: 80px;
}

.contact-form button {
  background: #0f2c3f;
  color: #fff;
  border: none;
  padding: 10px 30px;
  border-radius: 999px;
  cursor: pointer;
}

/* RIGHT */
.contact-right {
  display: grid;
  grid-template-columns: repeat(2, 200px);
  gap: 30px;
}

.info-card {
  background: rgba(0,0,0,0.45);
  color: #fff;
  padding: 30px 20px;
  border-radius: 8px;
  text-align: center;
  backdrop-filter: blur(4px);
}

.info-card span {
  font-size: 26px;
  display: block;
  margin-bottom: 10px;
}

.info-card p {
  font-size: 14px;
  line-height: 1.4;
}
/* ===== CONTACT WRAPPER ===== */
.contact-wrapper {
  display: flex;
  width: 100%;
  min-height: 85vh;
  background: linear-gradient(to bottom, #ffffff, #edf3ff);
}

/* ===== LEFT SIDE ===== */
.contact-form-area {
  width: 45%;
  padding: 90px 80px;
}

.contact-form-area h2 {
  font-size: 28px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 40px;
}

.input-row {
  display: flex;
  gap: 40px;
}

.input-group {
  display: flex;
  flex-direction: column;
  width: 100%;
}

.input-group label {
  font-size: 14px;
  margin-bottom: 6px;
}

.input-group input,
.input-group textarea {
  border: none;
  border-bottom: 1px solid #0f2c3f;
  background: transparent;
  padding: 6px 0;
  font-size: 14px;
  outline: none;
}

.input-group textarea {
  height: 70px;
  resize: none;
}

.input-group.full {
  margin-top: 30px;
}

.submit-btn {
  margin-top: 40px;
  background: #0f2c3f;
  color: white;
  border: none;
  padding: 10px 38px;
  border-radius: 999px;
  cursor: pointer;
  font-size: 14px;
}

/* ===== RIGHT SIDE ===== */
.contact-visual {
  width: 55%;
  position: relative;
  overflow: hidden;
}

.contact-visual img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: right center; /* ← déplace l’image vers la gauche */
}


/* ===== CARDS ===== */
.contact-cards {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  display: grid;
  grid-template-columns: repeat(2, 220px);
  gap: 30px;
}

.contact-card {
  background: rgba(120, 120, 120, 0.85);
  color: #ffffff;
  padding: 35px 20px;
  border-radius: 8px;
  text-align: center;
  backdrop-filter: blur(3px);
}

.contact-card .icon {
  font-size: 28px;
  display: block;
  margin-bottom: 12px;
}

.contact-card p {
  font-size: 14px;
  line-height: 1.4;
}
.contact-card .icon {
  width: 100px;
  height: 20px;
  margin-bottom: 8px;
  object-fit: contain;
  filter: brightness(0) invert(1);
}
.contribution-section {
  padding: 70px 120px;
  background: #ffffff;
}

/* Titre centré */
.contribution-section h2 {
  text-align: center;
  font-size: 26px;
  font-weight: 700;
  color: #0f2c3f;
  margin-bottom: 40px;
}

/* Texte aligné à gauche + lignes soulignées */
.contribution-text {
  max-width: 700px;
}

.contribution-text p {
  font-size: 25px;
  color: #222;
  
  margin-bottom: 8px;
 
  
  padding-bottom: 2px;
}

/* Bouton à gauche */
.contribute-btn {
  margin-top: 30px;
  background: #0f2c3f;
  color: white;
  border: none;
  padding: 12px 30px;
  border-radius: 999px;
  cursor: pointer;
  font-size: 14px;
  box-shadow: 0 6px 14px rgba(15, 44, 63, 0.25);
}
/* Validation Styles */
.error-message {
  color: #ff3860;
  font-size: 12px;
  margin-top: 5px;
  display: block;
  min-height: 18px;
}

.success-message {
  background-color: #23d160;
  color: white;
  padding: 12px 20px;
  border-radius: 6px;
  margin: 20px 0;
  text-align: center;
}

.error-message.global {
  background-color: #ff3860;
  color: white;
  padding: 12px 20px;
  border-radius: 6px;
  margin: 20px 0;
  text-align: center;
}

/* Form field error states */
.input-group input.error,
.input-group textarea.error {
  border-bottom-color: #ff3860;
}

.input-group input.success,
.input-group textarea.success {
  border-bottom-color: #23d160;
}

/* Error message container */
.messages-container {
  margin-bottom: 20px;
}

/* Responsive adjustments for error messages */
@media (max-width: 768px) {
  .error-message {
    font-size: 11px;
  }
  
  .success-message,
  .error-message.global {
    font-size: 14px;
    padding: 10px 15px;
  }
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
    .games-section {
  position: relative;
  width: 100%;
  height: 530px;
}

.grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  grid-template-rows: 1fr 1fr;
  height: 100%;
}

.box {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  font-weight: 600;
  font-family: Arial, sans-serif;
}

.blue {
  background-color: #1da1d8;
  color: white;
}

.white {
  background-color: white;
  color: #0a3d62;
}

/* Center Image */
.center-image {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 160px;      /* adjust size */
  transform: translate(-50%, -50%);
  z-index: 10;
}
.zaza {
    text-decoration: none;
    color: white;
}
.zazaza {
    text-decoration: none;
    color: #023646;
}
.quiz-intro {
  width: 100%;
  height: 530px;
  padding: 80px 10%;
  background-color: #ffffff;
}

.quiz-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 60px;
}

/* Text */
.quiz-text h1 {
  font-size: 56px;
  color: #1da1d8;
  margin-bottom: 10px;
   margin-top: -150px;
   margin-left: 50px;
}

.quiz-text p {
  font-size: 17px;
  color: #1da1d8;
  margin-bottom: 40px;
  font-weight: 200px;
  margin-top: -10px;
  margin-left: 50px;
}

/* Buttons */
.quiz-buttons {
  display: flex;
  flex-direction: column;
  gap: 20px;
  max-width: 220px;
  margin-left: 50px;
  
}

.btn {
  text-align: center;
  padding: 14px 0;
  border-radius: 30px;
  font-size: 18px;
  font-weight: 600;
  text-decoration: none;
  transition: 0.3s ease;
}

.btn.primary {
  background-color: #1da1d8;
  color: white;
}

.btn.secondary {
  background-color: #1da1d8;
  color: white;
}

.btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Image */
.quiz-image img {
  margin-top: -50px;
  margin-right: -400px;


}

/* Responsive */
@media (max-width: 900px) {
  .quiz-content {
    flex-direction: column;
    text-align: center;
  }

  .quiz-buttons {
    margin: auto;
  }
}
.quiz-history {
  position: relative;
  padding: 70px 12%;
  background: #ffffff;
  min-height: 520px;
  font-family: Arial, sans-serif;
}

/* Header */
.quiz-header h1 {
  font-size: 46px;
  color: #1da1d8;
  margin-bottom: 5px;
}

.timer {
  font-size: 14px;
  color: #8ecae6;
}

/* Card */
.quiz-card {
  margin-top: 25px;
  background: #f6f1e9;
  border-radius: 22px;
  padding: 35px 40px;
  width: 520px;
}

/* Question */
.question {
  font-size: 17px;
  color: #123a52;
  line-height: 1.6;
  margin-bottom: 30px;
}

.label {
  color: #6ec1ea;
  font-weight: 700;
}

/* Answers */
.answers {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.answers button {
  background: #6ec1ea;
  color: #ffffff;
  border: none;
  padding: 14px 22px;
  border-radius: 30px;
  font-size: 15px;
  text-align: left;
  cursor: pointer;
  transition: 0.3s ease;
  width: 220px;
}

.answers button:hover {
  background: #1da1d8;
}

/* Mascot */
.mascot {
  position: absolute;
  top: 115px;
  right: 14%;
  width: 120px;
}

/* Responsive */
@media (max-width: 900px) {
  .quiz-card {
    width: 100%;
  }

  .mascot {
    position: static;
    display: block;
    margin: 30px auto 0;
  }
}
.quiz-history {
  padding: 70px 0;
  background: #ffffff;
  font-family: Arial, sans-serif;
}

/* Header */
.quiz-header {
  width: 70%;
  margin: auto;
}

.quiz-header h1 {
  font-size: 46px;
  color: #1da1d8;
  margin-bottom: 5px;
}

.timer {
  font-size: 14px;
  color: #8ecae6;
}

/* Center card */
.quiz-wrapper {
  display: flex;
  justify-content: center;
  margin-top: 30px;
}

.quiz-card {
  position: relative;
  background: #f6f1e9;
  border-radius: 22px;
  padding: 40px;
  width: 520px;
}

/* Mascot on card */
.mascot {
  position: absolute;
  top: -35px;
  right: 20px;
  width: 90px;   /* small width */
}

/* Question */
.question {
  font-size: 17px;
  color: #123a52;
  line-height: 1.6;
  margin-bottom: 30px;
}

.label {
  color: #6ec1ea;
  font-weight: 700;
}

/* Answers */
.answers {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.answers button {
  background: #6ec1ea;
  color: white;
  border: none;
  padding: 14px 22px;
  border-radius: 30px;
  font-size: 15px;
  text-align: left;
  cursor: pointer;
  width: 220px;
  transition: 0.3s;
}

.answers button:hover {
  background: #1da1d8;
}

/* Responsive */
@media (max-width: 700px) {
  .quiz-card {
    width: 90%;
  }

  .mascot {
    width: 75px;
  }
}
/* Correct & Wrong */
.answers button.correct {
  background-color: #19c463 !important;
}

.answers button.wrong {
  background-color: #c62828 !important;
}

/* Next button */
.next-btn {
  display: none;
  margin: 30px auto 0;
  padding: 12px 30px;
  background: #0a3d62;
  color: white;
  border: none;
  border-radius: 30px;
  font-size: 15px;
  cursor: pointer;
}

/* Disable buttons after click */
.answers button:disabled {
  cursor: not-allowed;
  opacity: 0.9;
}
.next-btn {
  position: fixed;              /* stays bottom-right */
  bottom: 100px;
  right: 30px;
  padding: 8px 20px;
  background-color: #0a3d62;    /* dark blue */
  color: white;
  border: none;
  border-radius: 25px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  display: none;                /* hidden by default */
  box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  text-transform: lowercase;    /* "next" like photo */
}

.next-btn:hover {
  background-color: #08334f;
}
/* Overlay */
.popup-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.45);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 999;
}

/* Popup box */
.popup {
  background: white;
  padding: 30px 40px;
  border-radius: 20px;
  text-align: center;
  width: 320px;
  animation: scaleIn 0.3s ease;
}

.popup h2 {
  color: #19c463;
  margin-bottom: 10px;
}

.popup p {
  font-size: 16px;
  margin-bottom: 20px;
}

/* Button */
.popup button {
  padding: 10px 25px;
  background: #0a3d62;
  color: white;
  border: none;
  border-radius: 25px;
  cursor: pointer;
}

/* Animation */
@keyframes scaleIn {
  from {
    transform: scale(0.8);
    opacity: 0;
  }
  to {
    transform: scale(1);
    opacity: 1;
  }
}


  </style>
</head>

<body>
    <?php
// Show welcome message only once per session
if (!isset($_SESSION['welcome_shown'])) {
    echo '<div class="welcome-message" id="welcomeMessage">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>Welcome back, ' . htmlspecialchars($_SESSION['first_name']) . '!</strong>
                <p>You are now logged in to XplorTN</p>
            </div>
          </div>';
    $_SESSION['welcome_shown'] = true;
}
?>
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
<section class="quiz-history">

  <div class="quiz-header">
    <h1>culture</h1>
    <span id="timer" class="timer">00:10</span>
  </div>

  <div class="quiz-wrapper">

    <div class="quiz-card">

  <img src="zaza.png" class="mascot" alt="mascot">

  <p class="question">
    <span class="label">Question:</span>
   En quelle année la Tunisie a-t-elle obtenu son indépendance?
  </p>

  <div class="answers">
    <button data-correct="true">1. 1956</button>
    <button data-correct="false">2. 1954</button>
    <button data-correct="false">3. 1952</button>
  </div>

</div>

<!-- NEXT BUTTON -->
<button id="nextBtn" class="next-btn"><a href="acceuillogin.php" class="zaza">retour</a></button>

</section>
<!-- Congratulations Popup -->
<div id="successPopup" class="popup-overlay">
  <div class="popup">
    <h2>🎉 Félicitations !</h2>
    <p>Bonne réponse 👏</p>
    <button id="closePopup">Continuer</button>
  </div>
</div>

<script>
  let timeLeft = 10;
  const timerElement = document.getElementById("timer");

  const countdown = setInterval(() => {
    timeLeft--;

    timerElement.textContent = "00:" + (timeLeft < 10 ? "0" : "") + timeLeft;

    if (timeLeft <= 0) {
      clearInterval(countdown);
      timerElement.textContent = "Time up!";
    }
  }, 1000);
</script>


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
 
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const emailInput = document.getElementById('email');
    const nomInput = document.getElementById('nom');
    const adresseInput = document.getElementById('adresse');
    const messageInput = document.getElementById('message');
    
    // Email validation regex
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    // Real-time validation
    emailInput.addEventListener('blur', validateEmail);
    nomInput.addEventListener('blur', validateNom);
    adresseInput.addEventListener('blur', validateAdresse);
    messageInput.addEventListener('blur', validateMessage);
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        let isValid = true;
        
        isValid = validateEmail() && isValid;
        isValid = validateNom() && isValid;
        isValid = validateAdresse() && isValid;
        isValid = validateMessage() && isValid;
        
        if (isValid) {
            form.submit();
        }
    });
    
    function validateEmail() {
        const email = emailInput.value.trim();
        const errorElement = document.getElementById('email-error');
        
        if (!email) {
            showError(emailInput, errorElement, "L'email est requis");
            return false;
        }
        
        if (!emailRegex.test(email)) {
            showError(emailInput, errorElement, "Format d'email invalide");
            return false;
        }
        
        showSuccess(emailInput, errorElement);
        return true;
    }
    
    function validateNom() {
        const nom = nomInput.value.trim();
        const errorElement = document.getElementById('nom-error');
        
        if (!nom) {
            showError(nomInput, errorElement, "Le nom est requis");
            return false;
        }
        
        if (nom.length < 2) {
            showError(nomInput, errorElement, "Minimum 2 caractères");
            return false;
        }
        
        showSuccess(nomInput, errorElement);
        return true;
    }
    
    function validateAdresse() {
        const adresse = adresseInput.value.trim();
        const errorElement = document.getElementById('adresse-error');
        
        if (!adresse) {
            showError(adresseInput, errorElement, "L'adresse est requise");
            return false;
        }
        
        if (adresse.length < 5) {
            showError(adresseInput, errorElement, "Adresse trop courte");
            return false;
        }
        
        showSuccess(adresseInput, errorElement);
        return true;
    }
    
    function validateMessage() {
        const message = messageInput.value.trim();
        const errorElement = document.getElementById('message-error');
        
        if (!message) {
            showError(messageInput, errorElement, "Le message est requis");
            return false;
        }
        
        if (message.length < 10) {
            showError(messageInput, errorElement, "Minimum 10 caractères");
            return false;
        }
        
        showSuccess(messageInput, errorElement);
        return true;
    }
    
    function showError(input, errorElement, message) {
        input.classList.remove('success');
        input.classList.add('error');
        errorElement.textContent = message;
    }
    
    function showSuccess(input, errorElement) {
        input.classList.remove('error');
        input.classList.add('success');
        errorElement.textContent = '';
    }
    
    // Display any server-side errors
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('error')) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message global';
        
        switch(urlParams.get('error')) {
            case 'validation':
                errorDiv.textContent = 'Veuillez corriger les erreurs dans le formulaire.';
                break;
            case 'db':
                errorDiv.textContent = 'Erreur de base de données. Veuillez réessayer.';
                break;
            case 'insert':
                errorDiv.textContent = 'Erreur lors de l\'enregistrement. Veuillez réessayer.';
                break;
            default:
                errorDiv.textContent = 'Une erreur est survenue.';
        }
        
        form.parentNode.insertBefore(errorDiv, form);
    }
});
</script>
<script>
  const buttons = document.querySelectorAll(".answers button");
  const nextBtn = document.getElementById("nextBtn");
  const popup = document.getElementById("successPopup");
  const closePopup = document.getElementById("closePopup");

  buttons.forEach(button => {
    button.addEventListener("click", () => {

      buttons.forEach(btn => btn.disabled = true);

      const isCorrect = button.dataset.correct === "true";

      if (isCorrect) {
        buttons.forEach(btn => {
          if (btn.dataset.correct === "true") {
            btn.classList.add("correct");
          } else {
            btn.classList.add("wrong");
          }
        });

        // Show popup
        setTimeout(() => {
          popup.style.display = "flex";
        }, 500);

        // Show next button
        nextBtn.style.display = "block";

      } else {
        button.classList.add("wrong");

        setTimeout(() => {
          location.reload();
        }, 1200);
      }
    });
  });

  // Close popup
  closePopup.addEventListener("click", () => {
    popup.style.display = "none";
  });
</script>

<script>
// Auto-hide welcome message after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const welcomeMessage = document.getElementById('welcomeMessage');
    if (welcomeMessage) {
        setTimeout(() => {
            welcomeMessage.style.animation = 'fadeOut 0.5s ease';
            setTimeout(() => {
                welcomeMessage.style.display = 'none';
            }, 500);
        }, 5000);
    }

    // Logout confirmation
    const logoutBtn = document.querySelector('a[href*="logout"]');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    }
});
</script>
<script>
  const buttons = document.querySelectorAll(".answers button");
  const nextBtn = document.getElementById("nextBtn");

  buttons.forEach(button => {
    button.addEventListener("click", () => {

      // Disable all buttons
      buttons.forEach(btn => btn.disabled = true);

      const isCorrect = button.dataset.correct === "true";

      if (isCorrect) {
        // Show correct & wrong
        buttons.forEach(btn => {
          if (btn.dataset.correct === "true") {
            btn.classList.add("correct");
          } else {
            btn.classList.add("wrong");
          }
        });

        // Show next button
        nextBtn.style.display = "block";

      } else {
        // Wrong answer
        button.classList.add("wrong");

        // Reload after 1.2 seconds
        setTimeout(() => {
          location.reload();
        }, 1200);
      }

    });
  });

  // Next button action (you can change this later)
  nextBtn.addEventListener("click", () => {
    
  });
</script>

</body>