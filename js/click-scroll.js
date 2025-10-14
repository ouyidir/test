//jquery-click-scroll
//by syamsul'isul' Arifin

var sectionArray = [1, 2, 3, 4, 5, 6];

$.each(sectionArray, function(index, value){
          
     $(document).scroll(function(){
         var offsetSection = $('#' + 'section_' + value).offset().top - 90;
         var docScroll = $(document).scrollTop();
         var docScroll1 = docScroll + 1;
         
        
         if ( docScroll1 >= offsetSection ){
             $('.navbar-nav .nav-item .nav-link').removeClass('active');
             $('.navbar-nav .nav-item .nav-link:link').addClass('inactive');  
             $('.navbar-nav .nav-item .nav-link').eq(index).addClass('active');
             $('.navbar-nav .nav-item .nav-link').eq(index).removeClass('inactive');
         }
         
     });
    
    $('.click-scroll').eq(index).click(function(e){
        var offsetClick = $('#' + 'section_' + value).offset().top - 90;
        e.preventDefault();
        $('html, body').animate({
            'scrollTop':offsetClick
        }, 300)
    });
    
});

$(document).ready(function(){
    $('.navbar-nav .nav-item .nav-link:link').addClass('inactive');    
    $('.navbar-nav .nav-item .nav-link').eq(0).addClass('active');
    $('.navbar-nav .nav-item .nav-link:link').eq(0).removeClass('inactive');
});



const DATA = {
  esthetique: {
    title: "Esthétique dentaire",
    image: "images/esthetique.jpg",
    intro: "Sourire harmonieux avec facettes en céramique, blanchiment, composites et recontouring gingival.",
    note: "Bilan photo et simulation du sourire avant réalisation.",
    items: [
      {h:"Facettes et composites", p:"Corrigent forme, couleur et espaces."},
      {h:"Blanchiment clinique", p:"Éclaircissement supervisé et sécurisé."},
      {h:"Gingivectomie esthétique", p:"Rééquilibre la ligne des gencives."}
    ]
  },
  implantologie: {
    title: "Implantologie",
    image: "images/implantologie.jpg",
    intro: "Remplacement de dents par racines artificielles en titane.",
    note: "Planification 3D et précision optimale.",
    items: [
      {h:"Implant unitaire", p:"Remplace une dent sans toucher aux voisines."},
      {h:"Bridge sur implants", p:"Solution fixe pour plusieurs dents absentes."},
      {h:"Greffes osseuses", p:"Régénération osseuse si volume insuffisant."}
    ]
  },
  // ... ajoute ici le reste des services (chirurgie, orthodontie, etc.)
};

const titleEl = document.getElementById('title');
const introEl  = document.getElementById('intro');
const detailEl = document.getElementById('detail');
const noteEl   = document.getElementById('note');
const imgEl    = document.getElementById('serviceImage');

function render(key){
  const d = DATA[key];
  titleEl.textContent = d.title;
  introEl.textContent = d.intro;
  noteEl.textContent  = d.note;
  imgEl.src = d.image;
  imgEl.alt = d.title;
  detailEl.innerHTML = d.items.map(it => `
    <article class="card">
      <h3>${it.h}</h3>
      <p>${it.p}</p>
    </article>
  `).join('');
}

render('esthetique');

document.querySelectorAll('#serviceMenu button').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.querySelectorAll('#serviceMenu button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    render(btn.dataset.key);
    if (window.innerWidth < 900) {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  });
});
