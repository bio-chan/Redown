<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>มหาวิทยาลัย</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Header */
        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 32px;
            font-weight: 700;
        }

        /* Navigation */
        nav {
            background: #2c3e50;
            padding: 15px 0;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        nav a {
            color: white;
            margin: 0 25px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #3498db;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 120px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .hero-overlay {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .hero-btn {
            display: inline-block;
            background: #f39c12;
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
        }

        .hero-btn:hover {
            background: #e67e22;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(243, 156, 18, 0.6);
        }

        /* Sections */
        section {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        h2 {
            text-align: center;
            font-size: 36px;
            margin-bottom: 50px;
            color: #2c3e50;
            position: relative;
            font-weight: 700;
        }

        h2::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 15px auto 0;
            border-radius: 2px;
        }

        /* Cards Container */
        .news-container,
        .program-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        /* Cards */
        .news-card,
        .program-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .news-card:hover,
        .program-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .news-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .news-card h3,
        .program-card h3 {
            padding: 25px 20px 15px;
            font-size: 20px;
            color: #2c3e50;
            font-weight: 600;
        }

        .news-card p,
        .program-card p {
            padding: 0 20px;
            color: #7f8c8d;
            margin-bottom: 20px;
            font-size: 15px;
            line-height: 1.6;
        }

        .news-card a,
        .program-card a {
            display: inline-block;
            margin: 0 20px 20px;
            padding: 10px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .news-card a:hover,
        .program-card a:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Program Section Background */
        .program-section {
            background: #f8f9fa;
        }

        /* Features */
        .feature-section {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .feature-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .feature-box {
            background: white;
            padding: 40px 20px;
            text-align: center;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #667eea;
        }

        .feature-box:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }

        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 40px 20px;
            margin-top: 40px;
        }

        footer p {
            margin-bottom: 15px;
        }

        footer a {
            color: #3498db;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            h2 {
                font-size: 28px;
            }

            nav a {
                margin: 0 15px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>มหาวิทยาลัยเทคโนโลยีสุรายวิศะ</h1>
    </header>

    <nav>
        <a href="#home">หน้าแรก</a>
        <a href="#activity">กิจกรรม</a>
        <a href="#news">ข่าวสาร</a>
        <a href="#programs">หลักสูตร</a>
        <a href="#features">จุดเด่น</a>
    </nav>

    <div class="hero" id="home">
        <div class="hero-overlay">
            <h1>ก้าวสู่อนาคตแห่งนวัตกรรม</h1>
            <p>เปิดรับสมัครนักศึกษาใหม่ประจำปีการศึกษา 2568</p>
            <a href="#" class="hero-btn">สมัครเรียนตอนนี้</a>
        </div>
    </div>

    <section style="text-align: center;" id="activity">
        <h2>รูปภาพกิจกรรม</h2>
        <img src="assets/images/zochan.png" alt="zochan" style="max-width: 600px; width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
    </section>

    <section class="news-section" id="news">
        <h2>ข่าวประชาสัมพันธ์</h2>
        <div class="news-container">
            <div class="news-card">
                <img src="assets/images/news1.jpg" alt="News 1">
                <h3>พิธีเปิดอาคารวิจัยหลังใหม่</h3>
                <p>เปิดอาคารนวัตกรรมใหม่เพื่อรองรับงานวิจัยขั้นสูง</p>
                <a href="#">อ่านเพิ่มเติม</a>
            </div>
            <div class="news-card">
                <img src="assets/images/news2.jpg" alt="News 2">
                <h3>ทุนการศึกษา 2568</h3>
                <p>เปิดรับสมัครทุนสำหรับนักเรียนที่มีผลการเรียนดีเด่น</p>
                <a href="#">อ่านเพิ่มเติม</a>
            </div>
            <div class="news-card">
                <img src="assets/images/news3.jpg" alt="News 3">
                <h3>กิจกรรมเปิดบ้านมหาวิทยาลัย</h3>
                <p>เยี่ยมชมคณะต่าง ๆ และร่วมทดลองเรียนฟรี</p>
                <a href="#">อ่านเพิ่มเติม</a>
            </div>
        </div>
    </section>

    <section class="program-section" id="programs">
        <h2>หลักสูตรยอดนิยม</h2>
        <div class="program-container">
            <div class="program-card">
                <h3>💻 คณะวิทยาการคอมพิวเตอร์</h3>
                <p>สาขา AI, Data Science, Cyber Security</p>
                <a href="#">ดูหลักสูตร</a>
            </div>
            <div class="program-card">
                <h3>⚙️ คณะวิศวกรรมศาสตร์</h3>
                <p>เครื่องกล ไฟฟ้า คอมพิวเตอร์ หุ่นยนต์</p>
                <a href="#">ดูหลักสูตร</a>
            </div>
            <div class="program-card">
                <h3>📊 คณะบริหารธุรกิจ</h3>
                <p>การจัดการ การตลาดดิจิทัล</p>
                <a href="#">ดูหลักสูตร</a>
            </div>
        </div>
    </section>

    <section class="feature-section" id="features">
        <h2>จุดเด่นของมหาวิทยาลัย</h2>
        <div class="feature-container">
            <div class="feature-box">👨‍🏫 อาจารย์ผู้เชี่ยวชาญ</div>
            <div class="feature-box">🏢 สิ่งอำนวยความสะดวกครบครัน</div>
            <div class="feature-box">✈️ โครงการแลกเปลี่ยนต่างประเทศ</div>
            <div class="feature-box">💼 อัตรามีงานทำสูง</div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 มหาวิทยาลัย</p>
        <p>📞 โทรศัพท์: 02-123-4567 | 📧 อีเมล: contact@university.ac.th</p>
    </footer>
</body>
</html>

