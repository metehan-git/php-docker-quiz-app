function Soru(soruMetni, cevapSecenekleri, dogruCevap) {
    this.soruMetni = soruMetni;
    this.cevapSecenekleri = cevapSecenekleri;
    this.dogruCevap = dogruCevap; 
}

Soru.prototype.cevabiKontrolEt = function(cevap) {
    // Her iki değeri de küçük harfe çevirerek karşılaştır
    return cevap.toLowerCase() === this.dogruCevap.toLowerCase();   
};

