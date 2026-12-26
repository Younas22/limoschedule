/* LimoSchedule hero: real OpenStreetMap with vehicles driving real NYC routes (route geometry from OSRM). */
(function(){
var el=document.getElementById('heroLiveMap'); if(!el) return;
var R={"jfk":[[40.64457,-73.7774],[40.64488,-73.77739],[40.64518,-73.77697],[40.64566,-73.77675],[40.64618,-73.7769],[40.64663,-73.77736],[40.64683,-73.77815],[40.64674,-73.77931],[40.64821,-73.7817],[40.64848,-73.78389],[40.64887,-73.78525],[40.64909,-73.78543],[40.65132,-73.78579],[40.65368,-73.78718],[40.65426,-73.78792],[40.65592,-73.79149],[40.65714,-73.79267],[40.65789,-73.79284],[40.65856,-73.79273],[40.66176,-73.79109],[40.66242,-73.7904],[40.66359,-73.78774],[40.66429,-73.78733],[40.66489,-73.78755],[40.66522,-73.78839],[40.66528,-73.79129],[40.66653,-73.79414],[40.66674,-73.79941],[40.66698,-73.79992],[40.66793,-73.80074],[40.67184,-73.80084],[40.67385,-73.80124],[40.68603,-73.80718],[40.69801,-73.81406],[40.70544,-73.81767],[40.70929,-73.81993],[40.71068,-73.82111],[40.71252,-73.82328],[40.71576,-73.82556],[40.71724,-73.8261],[40.71999,-73.82611],[40.72126,-73.82655],[40.72378,-73.8283],[40.726,-73.83134],[40.72678,-73.83211],[40.73399,-73.83591],[40.73527,-73.83631],[40.73849,-73.83663],[40.74113,-73.83738],[40.74212,-73.83741],[40.74315,-73.83673],[40.74375,-73.83707],[40.74379,-73.83802],[40.73886,-73.84797],[40.73776,-73.85079],[40.73592,-73.85831],[40.73032,-73.87649],[40.72901,-73.87996],[40.72813,-73.88645],[40.7257,-73.89156],[40.72536,-73.89438],[40.7261,-73.90257],[40.72692,-73.90567],[40.72978,-73.91127],[40.7319,-73.91872],[40.73225,-73.91936],[40.73484,-73.92204],[40.73555,-73.92372],[40.73619,-73.92619],[40.73824,-73.93836],[40.7407,-73.94465],[40.74159,-73.94891],[40.74171,-73.95003],[40.74147,-73.95227],[40.74156,-73.95498],[40.74242,-73.95956],[40.74311,-73.96108],[40.74776,-73.96789],[40.74808,-73.9687],[40.74814,-73.9694],[40.74795,-73.97031],[40.74757,-73.9709],[40.74625,-73.97195],[40.74599,-73.97264],[40.74604,-73.97342],[40.74742,-73.97623],[40.74967,-73.98157],[40.75473,-73.97787],[40.75677,-73.98271],[40.75802,-73.9818],[40.75922,-73.98462],[40.758,-73.98551]],"lga":[[40.77336,-73.87469],[40.77281,-73.87453],[40.77292,-73.87442],[40.77333,-73.87458],[40.77319,-73.87564],[40.77345,-73.87588],[40.77327,-73.87634],[40.77289,-73.87684],[40.77246,-73.87645],[40.77203,-73.87653],[40.77126,-73.87826],[40.76894,-73.88224],[40.76783,-73.88474],[40.76667,-73.88896],[40.76642,-73.89044],[40.76657,-73.89338],[40.76608,-73.89438],[40.76432,-73.89512],[40.76309,-73.89653],[40.75876,-73.89954],[40.75717,-73.90003],[40.75578,-73.8997],[40.75256,-73.89774],[40.75017,-73.89719],[40.74604,-73.89481],[40.74516,-73.89468],[40.74432,-73.89493],[40.74355,-73.89561],[40.73943,-73.9008],[40.73706,-73.90653],[40.73663,-73.90798],[40.73547,-73.91673],[40.73526,-73.92166],[40.73699,-73.93066],[40.7382,-73.93818],[40.7407,-73.94465],[40.74159,-73.94891],[40.74171,-73.95003],[40.74147,-73.95227],[40.74156,-73.95498],[40.74233,-73.95915],[40.74311,-73.96108],[40.74802,-73.96851],[40.74814,-73.9694],[40.74795,-73.97031],[40.74757,-73.9709],[40.74636,-73.97179],[40.74599,-73.97264],[40.74601,-73.97337],[40.7471,-73.97584],[40.74764,-73.97676],[40.7527,-73.97306],[40.75435,-73.97697],[40.75499,-73.97651],[40.75473,-73.97593],[40.75426,-73.9763],[40.75434,-73.9768],[40.75283,-73.9779]],"bk":[[40.6782,-73.94415],[40.67735,-73.94423],[40.6775,-73.947],[40.68024,-73.94675],[40.68061,-73.95324],[40.68304,-73.96478],[40.69772,-73.96774],[40.69825,-73.98056],[40.69971,-73.98046],[40.69977,-73.98068],[40.69987,-73.98441],[40.70023,-73.98618],[40.70009,-73.98757],[40.70023,-73.98923],[40.71137,-74.00337],[40.71199,-74.00411],[40.71233,-74.00411],[40.71245,-74.00376],[40.71213,-74.00356],[40.71184,-74.0042],[40.71217,-74.0054],[40.71167,-74.00767],[40.71199,-74.00813],[40.70777,-74.01172],[40.7077,-74.01159]],"ues":[[40.7739,-73.95638],[40.77497,-73.9589],[40.75587,-73.97282],[40.75791,-73.97766],[40.75541,-73.97949],[40.75796,-73.98553],[40.7491,-73.99201],[40.74988,-73.99386]],"wb":[[40.70808,-73.95724],[40.71318,-73.95387],[40.71558,-73.95123],[40.71881,-73.94634],[40.72353,-73.93856],[40.72408,-73.93709],[40.7251,-73.93259],[40.72588,-73.93084],[40.72897,-73.92722],[40.73261,-73.92454],[40.73292,-73.92376],[40.73279,-73.92266],[40.73294,-73.92186],[40.73344,-73.92139],[40.7341,-73.92141],[40.73475,-73.92193],[40.73517,-73.92261],[40.73605,-73.92555],[40.73779,-73.93496],[40.74473,-73.93355],[40.74494,-73.93327],[40.74893,-73.93739],[40.74984,-73.93809],[40.76101,-73.96393],[40.75932,-73.96531],[40.76432,-73.9772],[40.76568,-73.97624],[40.7676,-73.98078],[40.76788,-73.98126],[40.76832,-73.98154],[40.76842,-73.9819]]};
var RIDES=[
 {r:'jfk',type:'limo',dur:46,off:0.15,from:'JFK Airport',to:'Times Square',color:'#2563EB'},
 {r:'lga',type:'taxi',dur:34,off:0.55,from:'LaGuardia',to:'',color:'#EAB308'},
 {r:'bk',type:'sedan',dur:26,off:0.3,from:'Brooklyn',to:'Wall Street',color:'#16A34A'},
 {r:'wb',type:'taxi',dur:30,off:0.1,color:'#EAB308'},
 {r:'ues',type:'limo',dur:20,off:0.6,color:'#2563EB'},
 {r:'jfk',type:'taxi',dur:46,off:0.68,color:'#EAB308'}
];
var CARS={
 limo:'<svg width="16" height="40" viewBox="0 0 16 40"><rect x="1" y="1" width="14" height="38" rx="4.5" fill="#0B0F19" stroke="#fff" stroke-width="1.2"/><rect x="3" y="5" width="10" height="5" rx="1.5" fill="#7DD3FC" opacity=".85"/><rect x="3" y="12" width="10" height="17" rx="1.5" fill="#1F2937"/><rect x="3" y="31" width="10" height="4" rx="1.5" fill="#7DD3FC" opacity=".6"/></svg>',
 taxi:'<svg width="16" height="28" viewBox="0 0 16 28"><rect x="1" y="1" width="14" height="26" rx="4.5" fill="#FACC15" stroke="#111" stroke-width="1"/><rect x="3" y="5" width="10" height="5" rx="1.5" fill="#1F2937" opacity=".85"/><rect x="5" y="12.5" width="6" height="3" rx="1" fill="#111"/><rect x="3" y="20" width="10" height="4" rx="1.5" fill="#1F2937" opacity=".7"/></svg>',
 sedan:'<svg width="16" height="28" viewBox="0 0 16 28"><rect x="1" y="1" width="14" height="26" rx="4.5" fill="#F8FAFC" stroke="#334155" stroke-width="1"/><rect x="3" y="5" width="10" height="5" rx="1.5" fill="#334155" opacity=".85"/><rect x="3" y="11" width="10" height="8" rx="1.5" fill="#CBD5E1"/><rect x="3" y="20" width="10" height="4" rx="1.5" fill="#334155" opacity=".7"/></svg>'
};
function boot(){
 var L=window.L;
 var map=L.map(el,{zoomControl:false,dragging:false,scrollWheelZoom:false,doubleClickZoom:false,boxZoom:false,keyboard:false,touchZoom:false,tap:false,zoomSnap:0.25,attributionControl:true});
 L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:18,attribution:'&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'}).addTo(map);
 map.attributionControl.setPrefix(false);
 map.fitBounds([[40.645,-74.015],[40.778,-73.79]],{padding:[8,8]});
 var hy=function(a,b){var R=6371e3,t=Math.PI/180,dl=(b[0]-a[0])*t,dn=(b[1]-a[1])*t,x=Math.sin(dl/2)*Math.sin(dl/2)+Math.cos(a[0]*t)*Math.cos(b[0]*t)*Math.sin(dn/2)*Math.sin(dn/2);return 2*R*Math.asin(Math.sqrt(x));};
 var prep={};
 Object.keys(R).forEach(function(k){var p=R[k],c=[0];for(var i=1;i<p.length;i++)c.push(c[i-1]+hy(p[i-1],p[i]));prep[k]={p:p,c:c,len:c[c.length-1]};});
 var drawn={};
 RIDES.forEach(function(ride){
  if(!drawn[ride.r]){drawn[ride.r]=1;
   L.polyline(prep[ride.r].p,{color:'#fff',weight:7,opacity:.9}).addTo(map);
   L.polyline(prep[ride.r].p,{color:ride.color,weight:4,opacity:.95}).addTo(map);}
  if(ride.from){var p=prep[ride.r].p;
   L.circleMarker(p[0],{radius:6,color:'#fff',weight:2.5,fillColor:'#16A34A',fillOpacity:1}).addTo(map).bindTooltip(ride.from,{permanent:true,direction:'left',className:'lm-tip',offset:[-6,0]});
   var e=L.circleMarker(p[p.length-1],{radius:6,color:'#fff',weight:2.5,fillColor:'#111827',fillOpacity:1}).addTo(map); if(ride.to) e.bindTooltip(ride.to,{permanent:true,direction:'right',className:'lm-tip',offset:[6,0]});}
  var icon=L.divIcon({className:'lm-car',html:'<div class="lm-car-in">'+CARS[ride.type]+'</div>',iconSize:[40,40],iconAnchor:[20,20]});
  ride.m=L.marker(prep[ride.r].p[0],{icon:icon,interactive:false,keyboard:false}).addTo(map);
 });
 function pos(k,f){var d=prep[k],t=f*d.len,c=d.c,i=1;while(i<c.length-1&&c[i]<t)i++;var seg=(t-c[i-1])/((c[i]-c[i-1])||1);var a=d.p[i-1],b=d.p[i];return {ll:[a[0]+(b[0]-a[0])*seg,a[1]+(b[1]-a[1])*seg],a:a,b:b};}
 function place(ride,f){var q=pos(ride.r,f);ride.m.setLatLng(q.ll);var pa=map.latLngToLayerPoint(q.a),pb=map.latLngToLayerPoint(q.b);var ang=Math.atan2(pb.x-pa.x,-(pb.y-pa.y))*180/Math.PI;var n=ride.m.getElement();if(n){var inn=n.firstChild;if(inn)inn.style.transform='rotate('+ang+'deg)';}}
 var reduce=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
 RIDES.forEach(function(r){place(r,r.off);});
 el.classList.add('is-ready');
 if(reduce) return;
 var visible=true,t0=performance.now();
 if('IntersectionObserver' in window){new IntersectionObserver(function(e){visible=e[0].isIntersecting;}).observe(el);}
 function tick(now){if(visible&&!document.hidden){var s=(now-t0)/1000;RIDES.forEach(function(r){place(r,((s/r.dur)+r.off)%1);});}requestAnimationFrame(tick);}
 requestAnimationFrame(tick);
}
function load(){
 var css=document.createElement('link');css.rel='stylesheet';css.href=el.dataset.css;document.head.appendChild(css);
 var s=document.createElement('script');s.src=el.dataset.js;s.async=true;s.onload=boot;document.head.appendChild(s);
}
if(document.readyState==='complete')setTimeout(load,200);else window.addEventListener('load',function(){setTimeout(load,200);});
})();
