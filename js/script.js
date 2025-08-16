
// Set the target date
var targetDate = new Date("2026-01-01T00:00:00").getTime();

// Update the countdown every second
var timer = setInterval(function() {
    var now = new Date().getTime();
    var distance = targetDate - now;

    // Check if countdown is finished
    if (distance < 0) {
        clearInterval(timer);
        document.getElementById("countdown").innerHTML = "انتهى التسجيل";
        return;
    }

    // Calculate days, hours, minutes, seconds
    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // Display the countdown
    document.getElementById("countdown").innerHTML =
        `<span><div class="num">${days}</div><small>أيام</small></span>` +
        `<span><div class="num">${hours}</div><small>ساعات</small></span>` +
        `<span><div class="num">${minutes}</div><small>دقائق</small></span>` +
        `<span><div class="num">${seconds}</div><small>ثواني</small></span>`;

}, 1000);




document.addEventListener("DOMContentLoaded", () => {

  // إزالة التكرارات
  let uniqueParticipants = participants.filter(
    (p, index, self) =>
      index === self.findIndex(t => t.name === p.name && t.email === p.email)
  );

  // زر اختيار الفائز
  document.getElementById("pickWinnerBtn").addEventListener("click", () => {
    let randomIndex = Math.floor(Math.random() * uniqueParticipants.length);
    let winner = uniqueParticipants[randomIndex];

    let card = document.getElementById("winnerCard");
    card.innerHTML = `
      <div style="
        padding: 20px;
        border-radius: 12px;
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
        color: #333;
        text-align: center;
        font-family: Arial, sans-serif;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      ">
        <h2>🎉 الفائز هو 🎉</h2>
        <p style="font-size: 20px; font-weight: bold;">${winner.name}</p>
        <p style="font-size: 16px;">${winner.email}</p>
      </div>
    `;
  });

});
