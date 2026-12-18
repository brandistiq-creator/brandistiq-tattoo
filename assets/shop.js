(function(){
var D=JSON.parse(document.getElementById("pd").textContent),dlg=document.getElementById("dlg"),last=null;
function el(t,c,x){var e=document.createElement(t);if(c)e.className=c;if(x!=null)e.textContent=x;return e}
function open(i){var p=D.p[i];if(!p)return;last=document.activeElement;dlg.textContent="";
 var w=el("div","dlg"),im=el("img");if(p.img){im.src=p.img;im.alt=p.name}else im.className="noimg";
 var tx=el("div","tx"),x=el("button","x","×");x.type="button";x.setAttribute("aria-label","Zatvori");x.onclick=function(){dlg.close()};
 tx.appendChild(x);tx.appendChild(el("h3","",p.name));tx.appendChild(el("div","price",p.price));
 var d=el("p","",p.desc);d.style.margin="0";tx.appendChild(d);
 var ul=el("ul");p.list.forEach(function(s){ul.appendChild(el("li","",s))});tx.appendChild(ul);
 var a=el("a","btn",D.order),n=el("p","note");n.setAttribute("role","status");a.href=p.pay||"#";
 if(p.pay){a.target="_blank";a.rel="noopener"}
 a.addEventListener("click",function(e){if(!p.pay){e.preventDefault();n.textContent="Poveznica za plaćanje još nije postavljena."}});
 tx.appendChild(a);tx.appendChild(n);tx.appendChild(el("p","secure",D.secure));
 w.appendChild(im);w.appendChild(tx);dlg.appendChild(w);
 if(dlg.showModal)dlg.showModal();else dlg.setAttribute("open","")}
document.querySelectorAll("[data-i]").forEach(function(b){b.addEventListener("click",function(){open(+b.dataset.i)})});
dlg.addEventListener("click",function(e){if(e.target===dlg)dlg.close()});
dlg.addEventListener("close",function(){dlg.textContent="";if(last)last.focus()});
var v=document.getElementById("hv");if(v&&matchMedia("(prefers-reduced-motion: reduce)").matches)v.pause();
})();
