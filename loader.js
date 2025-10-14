// js/loader.js
document.addEventListener('DOMContentLoaded', function () {
  var canvas = document.getElementById('circularLoader');
  if (!canvas) return; // إذا الكانفس غير موجود ما نكمل

  var ctx = canvas.getContext('2d');
  var al = 0;
  var start = 4.72; // زاوية البداية
  var cw = ctx.canvas.width;
  var ch = ctx.canvas.height;
  var sim;

  function progressSim() {
    var diff = ((al / 100) * Math.PI * 2 * 10).toFixed(2);
    ctx.clearRect(0, 0, cw, ch);
    ctx.lineWidth = 12;
    ctx.fillStyle = '#4285f4';
    ctx.strokeStyle = "#4285f4";
    ctx.textAlign = "center";
    ctx.font = "22px monospace";
    ctx.fillText(al + '%', cw * .52, ch * .5 + 5);
    ctx.beginPath();
    ctx.arc(100, 100, 75, start, diff / 10 + start, false);
    ctx.stroke();

    if (al >= 100) {
      clearInterval(sim);

      // استدعاء winner.php للحصول على اسم الرابح
      fetch('winner.php')
        .then(resp => resp.json())
        .then(data => {
          var winnerName = document.getElementById('winnerName');
          if (data.success) {
            winnerName.textContent = data.firstName + ' ' + data.lastName;
            alert("الرابح: " + data.firstName + " " + data.lastName);
          } else {
            winnerName.textContent = data.message || 'حدث خطأ';
          }

          // عرض المودال
          var myModal = new bootstrap.Modal(document.getElementById('modal'), { keyboard: false });
          myModal.show();

          // إعادة إظهار الزر وإخفاء اللودر
          document.querySelector('.loader-con').style.display = 'none';
          document.getElementById('winner').style.display = 'block';
          al = 0;
        })
        .catch(err => {
          document.getElementById('winnerName').textContent = 'خطأ في الاتصال بالسيرفر';
        });
    }
    al++;
  }

  var winBtn = document.getElementById('winner');
  if (winBtn) {
    winBtn.addEventListener('click', function () {
      document.querySelector('.loader-con').style.display = 'block';
      winBtn.style.display = 'none';
      al = 0;
      sim = setInterval(progressSim, 20); // سرعة التقدم (20ms = أسرع، ممكن تزودها لـ50 للتبطئة)
    });
  }
});
