(function(){
var D=JSON.parse(document.getElementById("d").textContent),CS=document.querySelector('meta[name=csrf]').content,app=document.getElementById("app"),msg=document.getElementById("msg");
D.site=D.site||{};D.products=D.products||[];
function el(t,c,x){var e=document.createElement(t);if(c)e.className=c;if(x!=null)e.textContent=x;return e}
function say(t){msg.textContent=t}
function api(a,body,isForm){return fetch("?a="+a,{method:"POST",headers:Object.assign({"X-CSRF":CS},isForm?{}:{"Content-Type":"application/json"}),body:isForm?body:JSON.stringify(body)}).then(function(r){return r.json().then(function(j){if(!r.ok)throw new Error(j.error||"Greška");return j})})}
function text(o,k,label,area){var l=el("label","",label),i=area?el("textarea"):el("input");if(!area)i.type="text";i.value=o[k]||"";i.addEventListener("input",function(){o[k]=i.value});l.appendChild(i);return l}
function media(o,k,label,video){var l=el("label","",label),pv=video?el("video","pv"):el("img","pv"),f=el("input");f.type="file";f.accept=video?"video/mp4,video/webm":"image/*";
 function show(){if(o[k]){pv.src="../"+o[k];pv.style.display="";if(video)pv.muted=true,pv.controls=true}else pv.style.display="none"}show();
 f.addEventListener("change",function(){if(!f.files[0])return;var fd=new FormData();fd.append("f",f.files[0]);say("Prenosim datoteku…");
  api("upload",fd,true).then(function(j){o[k]=j.path;show();say("Datoteka prenesena. Ne zaboravi spremiti promjene.")}).catch(function(e){say(e.message)})});
 l.appendChild(pv);l.appendChild(f);if(o[k]){var r=el("button","l s","Ukloni");r.type="button";r.onclick=function(){o[k]="";show()};l.appendChild(r)}return l}
function sec(title,open){var d=el("details","sec");if(open)d.open=true;d.appendChild(el("summary","",title));var b=el("div","in");d.appendChild(b);app.appendChild(d);return b}
function listEd(host,arr,mk,blank,addLabel){var box=el("div","in");host.appendChild(box);
 function draw(){box.textContent="";arr.forEach(function(it,ix){var w=el("div","item");w.appendChild(mk(it,ix,draw));
  var r=el("div","row"),u=el("button","l s","Gore"),d=el("button","l s","Dolje"),x=el("button","x s","Obriši");[u,d,x].forEach(function(b){b.type="button"});
  u.onclick=function(){if(ix>0){arr.splice(ix-1,0,arr.splice(ix,1)[0]);draw()}};d.onclick=function(){if(ix<arr.length-1){arr.splice(ix+1,0,arr.splice(ix,1)[0]);draw()}};
  x.onclick=function(){if(x.dataset.c){arr.splice(ix,1);draw()}else{x.dataset.c=1;x.textContent="Potvrdi"}};
  r.appendChild(u);r.appendChild(d);r.appendChild(x);w.appendChild(r);box.appendChild(w)});
  var a=el("button","",addLabel);a.type="button";a.onclick=function(){arr.push(blank());draw()};box.appendChild(a)}draw()}
var S=D.site;S.strip=S.strip||[];S.steps=S.steps||[];S.faq=S.faq||[];
var b=sec("Opće postavke i naslovnica",true);
[["title","Naslov stranice (kartica preglednika)"],["metaDesc","Opis za tražilice"],["brand","Naziv robne marke (slovo Q se ističe)"],["heroTitle","Veliki naslov"],["heroText","Podnaslov","a"],["btn1","Tekst prvog gumba"],["btn2","Tekst drugog gumba"]].forEach(function(f){b.appendChild(text(S,f[0],f[1],f[2]))});
b.appendChild(media(S,"heroVideo","Video na vrhu stranice (MP4 ili WEBM)",true));b.appendChild(media(S,"heroPoster","Slika dok se video učitava (nije obavezno)"));
b=sec("Traka prednosti ispod videa");listEd(b,S.strip,function(it,ix){var o={v:it};var l=text(o,"v","Tekst");l.querySelector("input").addEventListener("input",function(){S.strip[ix]=o.v});return l},function(){return ""},"+ Dodaj stavku");
b=sec("Kolekcija i plaćanje");[["collTitle","Naslov kolekcije"],["collLead","Uvodni tekst","a"],["orderBtn","Tekst gumba za plaćanje"],["secureNote","Napomena o sigurnosti plaćanja"]].forEach(function(f){b.appendChild(text(S,f[0],f[1],f[2]))});
b=sec("Artikli",true);b.appendChild(el("p","hint","Svaki artikl ima fotografiju, cijenu, opis i vlastitu poveznicu za kartično plaćanje (mora počinjati s https://)."));
listEd(b,D.products,function(p){var w=el("div","in");w.style.padding="0";w.appendChild(text(p,"name","Naziv"));var t=el("div","two");t.appendChild(text(p,"price","Cijena (npr. 7,90 €)"));t.appendChild(text(p,"tag","Oznaka (npr. Novo)"));w.appendChild(t);
 w.appendChild(text(p,"desc","Opis",1));var l=el("label","","Istaknute stavke (jedna u svakom retku)"),ta=el("textarea");ta.value=(p.list||[]).join("\n");ta.addEventListener("input",function(){p.list=ta.value.split("\n").map(function(x){return x.trim()}).filter(Boolean)});l.appendChild(ta);w.appendChild(l);
 var pl=text(p,"pay","Poveznica za kartično plaćanje");pl.querySelector("input").type="url";pl.querySelector("input").placeholder="https://";w.appendChild(pl);w.appendChild(media(p,"img","Fotografija"));return w},
 function(){return {id:"p"+Date.now().toString(36),name:"",price:"",tag:"",img:"",pay:"",desc:"",list:[]}},"+ Dodaj artikl");
b=sec("Upute (koraci)");b.appendChild(text(S,"howTitle","Naslov"));b.appendChild(text(S,"howLead","Uvodni tekst","a"));
listEd(b,S.steps,function(s){var w=el("div","in");w.style.padding="0";w.appendChild(text(s,"title","Naslov koraka"));w.appendChild(text(s,"text","Opis",1));return w},function(){return {title:"",text:""}},"+ Dodaj korak");
b=sec("Česta pitanja");b.appendChild(text(S,"faqTitle","Naslov"));
listEd(b,S.faq,function(f){var w=el("div","in");w.style.padding="0";w.appendChild(text(f,"q","Pitanje"));w.appendChild(text(f,"a","Odgovor",1));return w},function(){return {q:"",a:""}},"+ Dodaj pitanje");
b=sec("Podnožje i kontakt");[["footerText","Kratki opis"],["email","E-mail"],["instagram","Instagram"],["copyright","Tekst autorskih prava"]].forEach(function(f){b.appendChild(text(S,f[0],f[1]))});
b=sec("Promjena lozinke");var o=el("input"),n=el("input");o.type=n.type="password";o.autocomplete="current-password";n.autocomplete="new-password";
var lo=el("label","","Stara lozinka");lo.appendChild(o);var ln=el("label","","Nova lozinka (najmanje 10 znakova)");ln.appendChild(n);var pb=el("button","","Promijeni lozinku");pb.type="button";
pb.onclick=function(){api("pass",{old:o.value,new:n.value}).then(function(){say("Lozinka je promijenjena.");o.value=n.value=""}).catch(function(e){say(e.message)})};b.appendChild(lo);b.appendChild(ln);b.appendChild(pb);
var sv=document.getElementById("save");
sv.onclick=function(){for(var i=0;i<D.products.length;i++){var p=D.products[i];if(!(p.name||"").trim()){say("Svaki artikl mora imati naziv.");return}if(p.pay&&!/^https:\/\//i.test(p.pay)){say("Poveznica za plaćanje u artiklu „"+p.name+"” mora počinjati s https://");return}}
 sv.disabled=true;say("Spremam…");api("save",D).then(function(){say("Spremljeno. Promjene su odmah vidljive na stranici.")}).catch(function(e){say(e.message)}).then(function(){sv.disabled=false})};
})();
