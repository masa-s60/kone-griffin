const BackLayer = document.querySelector('.background');
const PopUp = document.querySelector('.pop-up');
const messageOpen = document.getElementById('verification');
const messageClose = document.getElementById('is-close');

/*----- 内容確認クリック時 -----*/
messageOpen.addEventListener('click', function(e){
  e.preventDefault();  
  if(PopUp.classList.contains('open') != true){
    BackLayer.classList.remove('close');
    PopUp.classList.remove('close');
    BackLayer.classList.add('open');
    PopUp.classList.add('open');
  }
});

/*----- 閉じるボタンクリック時 -----*/
messageClose.addEventListener('click', function(e){
  e.preventDefault();
  if(PopUp.classList.contains('close') != true){
    closePopUp();
  }
});

/*----- ポップアップ背景クリック時 -----*/
BackLayer.addEventListener('click', function(e){
  if(BackLayer.classList.contains('close') != true){
    closePopUp();
  }
});


function closePopUp() {
  BackLayer.classList.remove('open');
  PopUp.classList.remove('open');
  BackLayer.classList.add('close');
  PopUp.classList.add('close');
}