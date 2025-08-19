
const ui = new UI();
let quiz; // Quiz objesi fetch edildikten sonra oluşturulacak

ui.btnStart.addEventListener("click", function() {
    // Soruları veritabanından çek
    fetch('get_questions.php')
        .then(response => response.json())
        .then(data => {
            if (data.length > 0) {
                // Fetched sorularla Quiz objesini oluştur
                const soruListesi = data.map(item => new Soru(item.soruMetni, item.cevapSecenekleri, item.dogruCevap));
                quiz = new Quiz(soruListesi);
                
                // Quiz başladıktan sonraki işlemleri yap
                startTimer(10);
                startTimerLine();
                ui.quizBox.classList.add("active");
                ui.buttonBox.classList.remove("active");
                ui.soruGoster(quiz.soruGetir());
                ui.soruSayisiniGoster(quiz.soruIndex + 1, quiz.sorular.length);
                ui.btnNext.classList.remove("show");
            } else {
                // Hiç soru yoksa kullanıcıya bilgi ver
                alert("Veritabanında hiç soru bulunmamaktadır.");
            }
        })
        .catch(error => {
            console.error('Sorular çekilirken bir hata oluştu:', error);
            alert("Sorular yüklenirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.");
        });
});

ui.btnNext.addEventListener("click", function() {
    if(quiz && quiz.sorular.length > quiz.soruIndex) { // quiz objesinin varlığını kontrol et
        startTimer(10);
        startTimerLine();
        ui.soruGoster(quiz.soruGetir());
        ui.soruSayisiniGoster(quiz.soruIndex + 1, quiz.sorular.length);
        ui.btnNext.classList.remove("show");
    } else {
        ui.scoreBox.classList.add("active");
        ui.quizBox.classList.remove("active");
        ui.skoruGoster(quiz ? quiz.dogruCevapSayisi : 0, quiz ? quiz.sorular.length : 0); // quiz objesinin varlığını kontrol et
    }
});

function optionSelected(e) {
    clearInterval(counter);
    clearInterval(counterLine);
    let selectedElement = e.target;

    if(selectedElement.nodeName == "SPAN") {
        selectedElement = selectedElement.parentElement; // Tıklanan span ise parent div'i al
    }
    // data-key attribute'undan seçeneği al
    const cevap = selectedElement.dataset.key;
    
    const soru = quiz.soruGetir();

    if(soru.cevabiKontrolEt(cevap)) {
        quiz.dogruCevapSayisi += 1;
        selectedElement.classList.add("correct");
        selectedElement.insertAdjacentHTML("beforeend", ui.correctIcon);
    } else {
        selectedElement.classList.add("incorrect");
        selectedElement.insertAdjacentHTML("beforeend", ui.inCorrectIcon);
        // Yanlış cevapta doğru cevabı göster (isteğe bağlı)
        // const options = selectedElement.parentElement.querySelectorAll('.option');
        // for(let option of options) {
        //     if(option.textContent[0].toLowerCase() === soru.dogruCevap) {
        //         option.classList.add('correct');
        //         option.insertAdjacentHTML("beforeend", ui.correctIcon);
        //     }
        // }
    }

    quiz.soruIndex += 1;
    ui.disableAllOption();
    ui.btnNext.classList.add("show");
}

ui.btnQuit.addEventListener("click", function() {
    window.location.reload();
});

ui.btnReplay.addEventListener("click", function() {
    // Sayfayı yeniden yükleyerek quiz'i sıfırla ve baştan başlat
    window.location.reload(); 
});

let counter;
function startTimer(time) {
    counter = setInterval(timer, 1000);

    function timer() {
        ui.timeSecond.textContent = time;
        time--;

        if(time < 0) {
            clearInterval(counter);
            ui.timeText.textContent = "Süre Bitti";

            ui.disableAllOption();
            quiz.soruIndex += 1;

            ui.btnNext.classList.add("show");
        }
    }
}

let counterLine;
function startTimerLine() {
    let line_width = 0;

    counterLine = setInterval(timer, 20);

    function timer() {
        line_width += 1;

        ui.timeLine.style.width = line_width + "px";

        if(line_width > 549) {
            clearInterval(counterLine);
        }
    }
}
