<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSync - Негізгі жұмыс мазмұны (Dashboard)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo">LifeSync 🎓</a>
        <ul class="nav-links">
            <li><a href="index.php">Басты бет</a></li>
            <li><a href="dashboard.php" class="active">Негізгі жұмыс мазмұны</a></li>
            <li><a href="login.php">Кіру / Тіркелу</a></li>
        </ul>
    </header>

    <main class="main-wrapper">
        <div class="hero-section" style="text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h2>Студенттің басқару панелі (Dashboard)</h2>
                <a href="index.php" class="btn" style="background-color: #e74c3c; padding: 8px 20px; font-size: 14px;">Шығу</a>
            </div>
            <p style="margin: 0 0 30px 0; max-width: 100%;">Бұл жерде сіз банк карталарын таңдап, күнделікті мақсаттар мен трекерлерді интерактивті түрде басқара аласыз.</p>

            <!-- 1-бөлім: Банк карталарын таңдау -->
            <div style="background: #f8fafc; padding: 25px; border-radius: 12px; margin-bottom: 30px; border-left: 5px solid #2ecc71;">
                <h3>💳 Smart Wallet (Банктерді таңдау)</h3>
                <p style="font-size: 14px; color: #666; margin: 10px 0 15px 0;">Балансын тексеру үшін банк картасын басыңыз:</p>
                
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <button class="bank-btn" data-bank="Kaspi Gold" style="padding: 10px 20px; border: 2px solid #3498db; background: #fff; border-radius: 8px; cursor: pointer; font-weight: bold;">Kaspi Gold</button>
                    <button class="bank-btn" data-bank="BCC Card" style="padding: 10px 20px; border: 2px solid #ddd; background: #fff; border-radius: 8px; cursor: pointer; font-weight: bold;">BCC Card</button>
                    <button class="bank-btn" data-bank="Freedom Finance" style="padding: 10px 20px; border: 2px solid #ddd; background: #fff; border-radius: 8px; cursor: pointer; font-weight: bold;">Freedom Finance</button>
                </div>
                <p id="selected-bank-info" style="margin-top: 15px; font-weight: 600; color: #27ae60;">Таңдалған банк: Kaspi Gold (Баланс: ₸ 45,000)</p>
            </div>

            <!-- 2-бөлім: Трекерлерді басқару -->
            <div style="background: #f8fafc; padding: 25px; border-radius: 12px; border-left: 5px solid #3498db;">
                <h3>🎯 Денсаулық және оқу трекерлері</h3>
                <p style="font-size: 14px; color: #666; margin: 10px 0 15px 0;">Орындалған мақсаттарды белгілеңіз:</p>
                
                <ul style="list-style: none;">
                    <li style="margin-bottom: 12px; padding: 12px; background: #fff; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                        <span>💧 Күнделікті 2 литр су ішу</span>
                        <button class="complete-btn" style="padding: 6px 15px; background: #2ecc71; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Орындалды</button>
                    </li>
                    <li style="margin-bottom: 12px; padding: 12px; background: #fff; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                        <span>📚 1 сағат программинг оқу</span>
                        <button class="complete-btn" style="padding: 6px 15px; background: #2ecc71; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Орындалды</button>
                    </li>
                    <li style="padding: 12px; background: #fff; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                        <span>🏃‍♂️ 30 минут спорт / жаттығу</span>
                        <button class="complete-btn" style="padding: 6px 15px; background: #2ecc71; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">Орындалды</button>
                    </li>
                </ul>
                <p id="tracker-status" style="margin-top: 15px; font-weight: 600; color: #e67e22;">Жағдай: Барлық мақсаттар орындалу үстінде!</p>
            </div>
        </div>
    </main>

    <!-- Dashboard скрипті -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const bankButtons = document.querySelectorAll(".bank-btn");
            const bankInfo = document.getElementById("selected-bank-info");

            bankButtons.forEach(button => {
                button.addEventListener("click", function () {
                    bankButtons.forEach(btn => btn.style.borderColor = "#ddd");
                    this.style.borderColor = "#3498db";
                    
                    const bankName = this.getAttribute("data-bank");
                    let balance = "₸ 45,000";
                    if(bankName === "BCC Card") balance = "₸ 12,300";
                    if(bankName === "Freedom Finance") balance = "₸ 98,000";

                    bankInfo.textContent = `Таңдалған банк: ${bankName} (Баланс: ${balance})`;
                });
            });

            const completeButtons = document.querySelectorAll(".complete-btn");
            const trackerStatus = document.getElementById("tracker-status");

            completeButtons.forEach(btn => {
                btn.addEventListener("click", function () {
                    if (this.textContent === "Орындалды") {
                        this.textContent = "Аяқталды ✔";
                        this.style.background = "#e74c3c";
                        this.parentElement.style.textDecoration = "line-through";
                        this.parentElement.style.color = "#888";
                        trackerStatus.textContent = "Керемет! Мақсаттардың бірі сәтті орындалды!";
                        trackerStatus.style.color = "#27ae60";
                    } else {
                        this.textContent = "Орындалды";
                        this.style.background = "#2ecc71";
                        this.parentElement.style.textDecoration = "none";
                        this.parentElement.style.color = "#2c3e50";
                        trackerStatus.textContent = "Жағдай: Мақсаттар қайта белсендірілді!";
                        trackerStatus.style.color = "#e67e22";
                    }
                });
            });
        });
    </script>
</body>
</html>