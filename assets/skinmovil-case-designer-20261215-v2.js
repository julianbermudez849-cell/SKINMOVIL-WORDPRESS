(function(){
function normalizeText(v){return String(v||'').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]/g,'');}
var models={"Apple":[["iPhone 11",150.9,75.7,8.3,"iphone11"],["iPhone 12 mini",131.5,64.2,7.4,"dual-diag"],["iPhone 12",146.7,71.5,7.4,"dual-diag"],["iPhone 12 Pro",146.7,71.5,7.4,"triple14"],["iPhone 12 Pro Max",160.8,78.1,7.4,"triple14"],["iPhone 13 mini",131.5,64.2,7.65,"dual-diag"],["iPhone 13",146.7,71.5,7.65,"dual-diag"],["iPhone 13 Pro",146.7,71.5,7.65,"triple14"],["iPhone 13 Pro Max",160.8,78.1,7.65,"triple14"],["iPhone 14",146.7,71.5,7.8,"dual-diag"],["iPhone 14 Plus",160.8,78.1,7.8,"dual-diag"],["iPhone 14 Pro",147.46,71.45,7.85,"triple14"],["iPhone 14 Pro Max",160.7,77.6,7.85,"triple14"],["iPhone 15",147.6,71.6,7.8,"dual-diag"],["iPhone 15 Plus",160.9,77.8,7.8,"dual-diag"],["iPhone 15 Pro",146.6,70.6,8.25,"triple14"],["iPhone 15 Pro Max",159.9,76.7,8.25,"triple14"],["iPhone 16",147.6,71.6,7.8,"dual-vertical"],["iPhone 16 Plus",160.9,77.8,7.8,"dual-vertical"],["iPhone 16 Pro",149.6,71.5,8.25,"triple14"],["iPhone 16 Pro Max",163,77.6,8.25,"triple14"],["iPhone 16e",146.7,71.5,7.8,"single"],["iPhone 17",149.6,71.5,8,"dual-vertical"],["iPhone 17 Pro",150,71.9,8.75,"plateau"],["iPhone 17 Pro Max",163.4,78,8.75,"plateau"],["iPhone Air",156.2,74.7,5.6,"air-single"],["iPhone 17e",146.7,71.5,7.8,"single"]],"Samsung":[["Galaxy S23",146.3,70.9,7.6,"samsung"],["Galaxy S23+",157.8,76.2,7.6,"samsung"],["Galaxy S23 Ultra",163.4,78.1,8.9,"samsung-ultra"],["Galaxy S24",147,70.6,7.6,"samsung"],["Galaxy S24+",158.5,75.9,7.7,"samsung"],["Galaxy S24 Ultra",162.3,79,8.6,"samsung-ultra"],["Galaxy S25",146.9,70.5,7.2,"samsung"],["Galaxy S25+",158.4,75.8,7.3,"samsung"],["Galaxy S25 Ultra",162.8,77.6,8.2,"samsung-ultra"],["Galaxy A15",160.1,76.8,8.4,"samsung"],["Galaxy A25",161,76.5,8.3,"samsung"],["Galaxy A35",161.7,78,8.2,"samsung"],["Galaxy A55",161.1,77.4,8.2,"samsung"],["Galaxy Z Flip 5",165.1,71.9,6.9,"samsung"],["Galaxy Z Flip 6",165.1,71.9,6.9,"samsung"]],"Xiaomi":[["Redmi Note 12",165.7,76,7.9,"xiaomi"],["Redmi Note 13",162.2,75.6,7.97,"xiaomi"],["Redmi Note 14 Pro",162.3,74.4,8.2,"xiaomi"],["Redmi 13C",168,78,8.1,"xiaomi"],["POCO X6",161.2,74.2,8,"xiaomi"],["POCO X7",162.3,74.4,8.4,"xiaomi"],["Xiaomi 13",152.8,71.5,7.98,"xiaomi"],["Xiaomi 14",152.8,71.5,8.2,"xiaomi"],["Xiaomi 14 Ultra",161.4,75.3,9.2,"xiaomi"]],"Motorola":[["Moto G54",161.6,73.8,8,"moto-dual"],["Moto G84",160,74.4,7.6,"moto-dual"],["Moto G85",161.9,73.1,7.6,"moto-dual"],["Edge 40",158.4,72,7.6,"moto-triple"],["Edge 50",161.1,72.4,7.8,"moto-triple"],["Edge 50 Pro",161.2,72.4,8.2,"moto-triple"]],"Huawei":[["P30",149.1,71.4,7.6,"huawei"],["P40",148.9,71.06,8.5,"huawei"],["P50 Pro",158.8,72.8,8.5,"huawei"],["P60 Pro",161,74.5,8.3,"huawei"],["Pura 70",157.6,74.3,7.95,"huawei"],["Nova 12",161.3,75,6.9,"huawei"]],"Otra marca":[]};
function startDesigner(){
 var root=document.getElementById('smc-designer');
 if(!root || root.getAttribute('data-smc-ready-v2')==='1') return false;
 var $=function(id){return root.querySelector('#'+id);};
 var brand=$('smc-brand'),search=$('smc-search'),list=$('smc-model'),canvas=$('smc-canvas');
 var file=$('smc-file'),ctx=canvas&&canvas.getContext?canvas.getContext('2d'):null;
 if(!brand||!search||!list||!canvas||!ctx) return false;
 root.setAttribute('data-smc-ready-v2','1');
 var selected=null,photo=null,sourceFile=null,zoom=1,panX=0,panY=0,dragging=false,lastX=0,lastY=0;
 function say(msg){var el=$('smc-status');if(el)el.textContent=msg;}
 function rounded(x,y,w,h,r,fill,stroke,lw){
  r=Math.min(r,w/2,h/2);ctx.beginPath();ctx.moveTo(x+r,y);ctx.arcTo(x+w,y,x+w,y+h,r);ctx.arcTo(x+w,y+h,x,y+h,r);ctx.arcTo(x,y+h,x,y,r);ctx.arcTo(x,y,x+w,y,r);ctx.closePath();
  if(fill){ctx.fillStyle=fill;ctx.fill();}if(stroke){ctx.strokeStyle=stroke;ctx.lineWidth=lw||1;ctx.stroke();}
 }
 function drawLens(x,y,r){
  ctx.save();ctx.fillStyle='#111820';ctx.beginPath();ctx.arc(x,y,r,0,Math.PI*2);ctx.fill();ctx.strokeStyle='#9ca8b6';ctx.lineWidth=Math.max(1,r*.14);ctx.stroke();
  ctx.fillStyle='#294568';ctx.beginPath();ctx.arc(x-r*.15,y-r*.15,r*.49,0,Math.PI*2);ctx.fill();ctx.fillStyle='rgba(190,222,255,.65)';ctx.beginPath();ctx.arc(x-r*.23,y-r*.23,r*.14,0,Math.PI*2);ctx.fill();ctx.restore();
 }
 var modelCameraProfiles={
  galaxys23:{w:34,h:55,plate:'none',lenses:[{x:10,y:9,r:5.6},{x:10,y:27,r:5.6},{x:10,y:45,r:5.6}],flash:[{x:25,y:10,r:2.1}]},
  galaxys23plus:{w:34,h:55,plate:'none',lenses:[{x:10,y:9,r:5.7},{x:10,y:27,r:5.7},{x:10,y:45,r:5.7}],flash:[{x:25,y:10,r:2.1}]},
  galaxys23ultra:{w:44,h:72,plate:'none',lenses:[{x:10,y:9,r:5.9},{x:10,y:27,r:5.9},{x:10,y:45,r:5.9},{x:10,y:63,r:5.9},{x:29,y:16,r:3.1}],flash:[{x:29,y:48,r:2.2},{x:29,y:62,r:1.8}]},
  galaxys24:{w:34,h:56,plate:'none',lenses:[{x:10,y:9,r:5.6},{x:10,y:28,r:5.6},{x:10,y:47,r:5.6}],flash:[{x:25,y:10,r:2.1}]},
  galaxys24plus:{w:34,h:56,plate:'none',lenses:[{x:10,y:9,r:5.7},{x:10,y:28,r:5.7},{x:10,y:47,r:5.7}],flash:[{x:25,y:10,r:2.1}]},
  galaxys24ultra:{w:45,h:72,plate:'none',lenses:[{x:10,y:9,r:6.0},{x:10,y:28,r:6.0},{x:10,y:47,r:6.0},{x:10,y:66,r:5.5}],flash:[{x:29,y:12,r:2.2},{x:29,y:48,r:2.0}]},
  galaxys25:{w:34,h:56,plate:'none',lenses:[{x:10,y:9,r:5.6},{x:10,y:28,r:5.6},{x:10,y:47,r:5.6}],flash:[{x:25,y:10,r:2.1}]},
  galaxys25plus:{w:34,h:56,plate:'none',lenses:[{x:10,y:9,r:5.7},{x:10,y:28,r:5.7},{x:10,y:47,r:5.7}],flash:[{x:25,y:10,r:2.1}]},
  galaxys25ultra:{w:46,h:74,plate:'none',lenses:[{x:10,y:9,r:6.0},{x:10,y:28,r:6.0},{x:10,y:47,r:6.0},{x:10,y:66,r:5.6}],flash:[{x:29,y:12,r:2.2},{x:29,y:48,r:2.0}]},
  galaxya15:{w:33,h:52,plate:'none',lenses:[{x:10,y:9,r:5.0},{x:10,y:26,r:5.0},{x:10,y:43,r:5.0}],flash:[{x:25,y:10,r:2.0}]},
  galaxya25:{w:34,h:55,plate:'none',lenses:[{x:10,y:9,r:5.2},{x:10,y:27,r:5.2},{x:10,y:45,r:5.2}],flash:[{x:25,y:10,r:2.0}]},
  galaxya35:{w:34,h:57,plate:'none',lenses:[{x:10,y:9,r:5.5},{x:10,y:28,r:5.5},{x:10,y:47,r:5.5}],flash:[{x:25,y:11,r:2.0}]},
  galaxya55:{w:35,h:58,plate:'none',lenses:[{x:10,y:9,r:5.7},{x:10,y:28,r:5.7},{x:10,y:48,r:5.7}],flash:[{x:26,y:11,r:2.0}]},
  galaxyzflip5:{w:38,h:46,plate:'none',lenses:[{x:10,y:11,r:6.0},{x:10,y:31,r:6.0}],flash:[{x:28,y:11,r:2.2}]},
  galaxyzflip6:{w:38,h:46,plate:'none',lenses:[{x:10,y:11,r:6.0},{x:10,y:31,r:6.0}],flash:[{x:28,y:11,r:2.2}]},

  redminote12:{w:43,h:53,plate:'rounded',lenses:[{x:12,y:12,r:7.1},{x:12,y:34,r:6.2},{x:31,y:34,r:3.5}],flash:[{x:31,y:12,r:2.4}]},
  redminote13:{w:45,h:55,plate:'rounded',lenses:[{x:12,y:12,r:7.5},{x:12,y:35,r:7.0},{x:33,y:12,r:3.4}],flash:[{x:33,y:35,r:2.3}]},
  redminote14pro:{w:48,h:51,plate:'rounded',lenses:[{x:13,y:13,r:7.0},{x:35,y:13,r:6.0},{x:13,y:36,r:6.0}],flash:[{x:35,y:36,r:2.4}]},
  redmi13c:{w:43,h:47,plate:'rounded',lenses:[{x:12,y:12,r:6.3},{x:31,y:12,r:5.5},{x:12,y:32,r:5.0}],flash:[{x:31,y:32,r:2.1}]},
  pocox6:{w:55,h:37,plate:'wide',lenses:[{x:12,y:12,r:7.0},{x:34,y:12,r:6.2}],flash:[{x:12,y:29,r:2.2}]},
  pocox7:{w:48,h:52,plate:'rounded',lenses:[{x:13,y:13,r:7.1},{x:13,y:36,r:6.0},{x:34,y:13,r:3.8}],flash:[{x:34,y:36,r:2.2}]},
  xiaomi13:{w:43,h:45,plate:'rounded',lenses:[{x:12,y:12,r:6.2},{x:12,y:33,r:6.2},{x:32,y:12,r:5.0}],flash:[{x:32,y:33,r:2.1}]},
  xiaomi14:{w:44,h:47,plate:'rounded',lenses:[{x:12,y:12,r:6.5},{x:12,y:34,r:6.5},{x:33,y:12,r:5.2}],flash:[{x:33,y:34,r:2.2}]},
  xiaomi14ultra:{w:53,h:53,plate:'circle',lenses:[{x:16,y:16,r:7.2},{x:37,y:16,r:7.2},{x:16,y:37,r:7.2},{x:37,y:37,r:7.2}],flash:[{x:47,y:5,r:2.1}]},

  motog54:{w:39,h:49,plate:'rounded',lenses:[{x:12,y:12,r:6.7},{x:12,y:33,r:6.2}],flash:[{x:29,y:12,r:2.2}]},
  motog84:{w:40,h:49,plate:'rounded',lenses:[{x:12,y:12,r:7.0},{x:12,y:33,r:6.5}],flash:[{x:29,y:12,r:2.2}]},
  motog85:{w:40,h:52,plate:'rounded',lenses:[{x:12,y:12,r:7.0},{x:12,y:34,r:6.2}],flash:[{x:29,y:12,r:2.2}]},
  edge40:{w:43,h:47,plate:'rounded',lenses:[{x:13,y:13,r:8.0},{x:13,y:35,r:6.2}],flash:[{x:33,y:13,r:2.2}]},
  edge50:{w:43,h:51,plate:'rounded',lenses:[{x:13,y:13,r:7.2},{x:13,y:35,r:6.2},{x:33,y:13,r:4.4}],flash:[{x:33,y:35,r:2.2}]},
  edge50pro:{w:47,h:52,plate:'rounded',lenses:[{x:13,y:13,r:7.4},{x:13,y:36,r:6.4},{x:35,y:13,r:5.0}],flash:[{x:35,y:36,r:2.3}]},

  p30:{w:36,h:61,plate:'rounded',lenses:[{x:12,y:10,r:5.6},{x:12,y:29,r:5.6},{x:12,y:48,r:5.6}],flash:[{x:27,y:10,r:2.2}]},
  p40:{w:43,h:61,plate:'rounded',lenses:[{x:12,y:11,r:6.0},{x:12,y:30,r:6.0},{x:12,y:49,r:6.0},{x:31,y:11,r:3.3}],flash:[{x:31,y:49,r:2.2}]},
  p50pro:{w:49,h:54,plate:'rounded',lenses:[{x:15,y:16,r:9.0},{x:15,y:39,r:8.0},{x:36,y:16,r:5.0}],flash:[{x:36,y:39,r:2.3}]},
  p60pro:{w:43,h:59,plate:'rounded',lenses:[{x:13,y:12,r:6.0},{x:13,y:31,r:8.0},{x:13,y:50,r:6.0}],flash:[{x:31,y:12,r:2.3}]},
  pura70:{w:47,h:49,plate:'rounded',lenses:[{x:13,y:13,r:6.8},{x:34,y:13,r:6.8},{x:23,y:34,r:7.0}],flash:[{x:36,y:37,r:2.2}]},
  nova12:{w:38,h:55,plate:'rounded',lenses:[{x:12,y:11,r:6.2},{x:12,y:31,r:6.2},{x:12,y:48,r:4.0}],flash:[{x:28,y:11,r:2.0}]}
 };
 function drawProfileCamera(x,y,s,pf){
  var ax=x+4*s,ay=y+4*s;
  if(pf.plate&&pf.plate!=='none'){
   var fill='#cbd1da',stroke='#aab2be',mw=pf.w*s,mh=pf.h*s;
   if(pf.plate==='circle'){
    ctx.beginPath();ctx.arc(ax+mw/2,ay+mh/2,Math.min(mw,mh)*.49,0,Math.PI*2);ctx.fillStyle=fill;ctx.fill();ctx.strokeStyle=stroke;ctx.lineWidth=Math.max(1,s*.5);ctx.stroke();
    ctx.beginPath();ctx.arc(ax+mw/2,ay+mh/2,Math.min(mw,mh)*.43,0,Math.PI*2);ctx.strokeStyle='rgba(255,255,255,.7)';ctx.lineWidth=Math.max(1,s*.35);ctx.stroke();
   }else{
    var radius=pf.plate==='wide'?5:8;
    rounded(ax,ay,mw,mh,radius*s,fill,stroke,Math.max(1,s*.45));
    if(pf.plate==='wide')rounded(ax+s,ay+s,mw-2*s,mh-2*s,4*s,'#303640','rgba(255,255,255,.2)',Math.max(1,s*.25));
   }
  }
  (pf.lenses||[]).forEach(function(l){drawLens(ax+l.x*s,ay+l.y*s,l.r*s);});
  (pf.flash||[]).forEach(function(f){
   ctx.save();ctx.fillStyle='#fff0cf';ctx.beginPath();ctx.arc(ax+f.x*s,ay+f.y*s,Math.max(1.5,f.r*s),0,Math.PI*2);ctx.fill();ctx.strokeStyle='rgba(160,145,112,.65)';ctx.lineWidth=Math.max(.7,s*.25);ctx.stroke();ctx.restore();
  });
  if(pf.plate==='wide'){
   ctx.fillStyle='rgba(255,255,255,.75)';ctx.font='600 '+Math.max(4,3.2*s)+'px Arial';ctx.textAlign='right';ctx.fillText('POCO',ax+pf.w*s-3*s,ay+pf.h*s-4*s);
  }
 }
 function drawCamera(x,y,s,w,type,modelName){
  var exact=modelCameraProfiles[normalizeText(modelName||'')];
  if(exact){drawProfileCamera(x,y,s,exact);return;}
  var p=function(n){return n*s;},ax=x+p(4),ay=y+p(4);
  function plate(wi,he){rounded(ax,ay,p(wi),p(he),p(8),'#cbd1da','#aab2be',Math.max(1,p(.4)));}
  if(type==='single'||type==='air-single'){plate(32,33);drawLens(ax+p(15),ay+p(15),p(7));}
  else if(type==='iphone11'){
   var ix=x+p(4.8),iy=y+p(4.8);
   rounded(ix,iy,p(34),p(34),p(7.5),'#d7dbe1','#aab2be',Math.max(1,p(.45)));
   rounded(ix+p(.9),iy+p(.9),p(32.2),p(32.2),p(6.8),'rgba(255,255,255,.08)','rgba(255,255,255,.5)',Math.max(1,p(.25)));
   drawLens(ix+p(12.1),iy+p(10.8),p(6.0));
   drawLens(ix+p(12.1),iy+p(25.2),p(5.8));
   ctx.fillStyle='#48515c';ctx.beginPath();ctx.arc(ix+p(25.2),iy+p(10.8),p(1.05),0,Math.PI*2);ctx.fill();
   ctx.fillStyle='#fff0d0';ctx.beginPath();ctx.arc(ix+p(25.2),iy+p(25.2),p(2.2),0,Math.PI*2);ctx.fill();
   ctx.strokeStyle='#c6cbd2';ctx.lineWidth=Math.max(1,p(.45));ctx.stroke();
  }
  else if(type==='dual-diag'){plate(41,44);drawLens(ax+p(12),ay+p(12),p(7));drawLens(ax+p(29),ay+p(30),p(7));}
  else if(type==='dual-vertical'){plate(36,51);drawLens(ax+p(17),ay+p(13),p(7));drawLens(ax+p(17),ay+p(38),p(7));}
  else if(type==='triple14'){plate(45,48);drawLens(ax+p(13),ay+p(13),p(6.5));drawLens(ax+p(13),ay+p(36),p(6.5));drawLens(ax+p(33),ay+p(24),p(6.5));}
  else if(type==='plateau'){plate(Math.max(48,w/s-8),49);drawLens(ax+p(14),ay+p(13),p(7));drawLens(ax+p(14),ay+p(36),p(7));drawLens(ax+p(35),ay+p(24),p(7));}
  else if(type==='samsung'||type==='samsung-ultra'){
   var n=type==='samsung-ultra'?4:3;for(var i=0;i<n;i++)drawLens(ax+p(10),ay+p(10+i*15),p(type==='samsung-ultra'?6.1:5.7));
  }
  else if(type==='moto-dual'||type==='moto-triple'){
   plate(37,51);var n2=type==='moto-triple'?3:2;for(var j=0;j<n2;j++)drawLens(ax+p(14),ay+p(11+j*16),p(6));
  }
  else if(type==='xiaomi'||type==='huawei'){
   ctx.fillStyle='#cbd1da';ctx.strokeStyle='#aab2be';ctx.beginPath();ctx.arc(ax+p(25),ay+p(26),p(22),0,Math.PI*2);ctx.fill();ctx.stroke();
   drawLens(ax+p(18),ay+p(18),p(6));drawLens(ax+p(33),ay+p(18),p(6));drawLens(ax+p(18),ay+p(34),p(6));
  }else{plate(35,49);drawLens(ax+p(16),ay+p(13),p(6));drawLens(ax+p(16),ay+p(35),p(6));}
  if(type!=='iphone11'){ctx.fillStyle='#fff1cf';ctx.beginPath();ctx.arc(ax+p(35),ay+p(8),p(2.6),0,Math.PI*2);ctx.fill();}
 }
 function draw(){
  var W=canvas.width,H=canvas.height;ctx.clearRect(0,0,W,H);
  var bg=ctx.createLinearGradient(0,0,W,H);bg.addColorStop(0,'#f9fafc');bg.addColorStop(1,'#edf0f4');ctx.fillStyle=bg;ctx.fillRect(0,0,W,H);
  if(!selected)return;
  var rim=1.2,cw=selected.w+rim*2,ch=selected.h+rim*2;
  var scale=Math.min((W-150)/cw,(H-180)/ch)*.68;
  var bw=selected.w*scale,bh=selected.h*scale,outerW=cw*scale,outerH=ch*scale;
  var ox=(W-outerW)/2,oy=(H-outerH)/2,bx=ox+rim*scale,by=oy+rim*scale,rad=Math.min(42,bw*.12);
  ctx.save();ctx.shadowColor='rgba(20,29,42,.22)';ctx.shadowBlur=23;ctx.shadowOffsetY=10;
  rounded(ox,oy,outerW,outerH,Math.min(47,rad+rim*scale),'#222a35','#111720',5);ctx.restore();
  ctx.save();ctx.beginPath();ctx.moveTo(bx+rad,by);ctx.arcTo(bx+bw,by,bx+bw,by+rad,rad);ctx.arcTo(bx+bw,by+bh,bx+bw-rad,by+bh,rad);ctx.arcTo(bx,by+bh,bx,by+bh-rad,rad);ctx.arcTo(bx,by,bx+rad,by,rad);ctx.closePath();ctx.clip();
  if(photo){
   var fit=Math.max(bw/photo.width,bh/photo.height),dw=photo.width*fit*zoom,dh=photo.height*fit*zoom;
   var maxX=Math.max(0,(dw-bw)/2),maxY=Math.max(0,(dh-bh)/2);
   panX=Math.max(-maxX,Math.min(maxX,panX));panY=Math.max(-maxY,Math.min(maxY,panY));
   ctx.drawImage(photo,bx+(bw-dw)/2+panX,by+(bh-dh)/2+panY,dw,dh);
  }else{
   var fill=ctx.createLinearGradient(bx,by,bx+bw,by+bh);fill.addColorStop(0,'#e7ebf1');fill.addColorStop(1,'#cfd6df');ctx.fillStyle=fill;ctx.fillRect(bx,by,bw,bh);
  }
  ctx.restore();
  rounded(bx,by,bw,bh,rad,null,'rgba(255,255,255,.75)',2);
  drawCamera(bx,by,scale,bw,selected.camera,selected.name);
  ctx.fillStyle='rgba(20,25,33,.55)';ctx.font='600 14px Arial';ctx.textAlign='center';ctx.fillText(selected.name,W/2,H-24);
  canvas.setAttribute('data-selected-model',selected.name);canvas.setAttribute('data-camera-profile',selected.camera);canvas.setAttribute('data-drawn','1');
 }
 function updateSpec(){
  $('smc-preview-name').textContent=selected.name;
  $('smc-spec').innerHTML='<span><strong>'+selected.h+'</strong> mm alto</span><span><strong>'+selected.w+'</strong> mm ancho</span><span>Medidas de referencia</span>';
 }
 function choose(m){
  selected={name:m[0],h:m[1],w:m[2],t:m[3],camera:m[4]};
  Array.prototype.forEach.call(list.querySelectorAll('button[data-model]'),function(b){b.setAttribute('aria-pressed',b.dataset.model===m[0]?'true':'false');});
  $('smc-custom-fields').hidden=true;updateSpec();draw();say('Carcasa actualizada: '+selected.name+'.');
 }
 function manual(name){
  selected={name:name||'Otro dispositivo',h:150,w:72,t:9,camera:'generic'};
  $('smc-preview-name').textContent=selected.name;updateSpec();draw();
 }
 function updateManual(){
  if(!selected||!selected.manual)manual($('smc-custom-model').value||search.value||'Otro dispositivo');
  var w=parseFloat($('smc-width').value),h=parseFloat($('smc-height').value);
  if(w>=55&&w<=100)selected.w=w;if(h>=115&&h<=190)selected.h=h;
  selected.name=$('smc-custom-model').value.trim()||search.value.trim()||selected.name;
  $('smc-preview-name').textContent=selected.name;updateSpec();draw();
 }
 function renderModels(reset){
  var all=models[brand.value]||[],q=normalizeText(search.value);
  var matches=q?all.filter(function(m){return normalizeText(m[0]).indexOf(q)!==-1;}):all.slice();
  list.innerHTML='';list.hidden=false;$('smc-custom-fields').hidden=true;
  if(!all.length){
   var noBrand=document.createElement('div');noBrand.className='smc-model-empty';noBrand.textContent='No hay modelos precargados para esta marca. Escribe el modelo e ingresa sus medidas.';list.appendChild(noBrand);
   $('smc-custom-fields').hidden=false;manual($('smc-custom-model').value||'Otro dispositivo');say('Configura las medidas del dispositivo para ver su carcasa.');return;
  }
  if(!matches.length){
   var noMatch=document.createElement('div');noMatch.className='smc-model-empty';noMatch.textContent='No encontramos «'+search.value+'». Cambia la búsqueda o configura el modelo manualmente.';list.appendChild(noMatch);
   $('smc-custom-fields').hidden=false;$('smc-custom-model').value=search.value;manual(search.value||'Otro dispositivo');
   say('No hay coincidencias. Puedes ingresar las medidas manualmente.');return;
  }
  matches.forEach(function(m){
   var btn=document.createElement('button');btn.type='button';btn.className='smc-model-option';btn.textContent=m[0];btn.dataset.model=m[0];btn.setAttribute('role','option');
   btn.setAttribute('aria-pressed',selected&&selected.name===m[0]?'true':'false');btn.addEventListener('click',function(){choose(m);});list.appendChild(btn);
  });
  $('smc-search-hint').textContent='Mostrando '+matches.length+' de '+all.length+' modelos. Selecciona uno.';
  var currentMatch=selected&&matches.find(function(m){return m[0]===selected.name;});
  if(reset||!currentMatch)choose(matches[0]);
  else draw();
 }
 brand.addEventListener('change',function(){
  search.value='';$('smc-custom-model').value='';$('smc-width').value='';$('smc-height').value='';renderModels(true);
 });
 search.addEventListener('input',function(){renderModels(false);});
 $('smc-custom-model').addEventListener('input',function(){if(selected&&selected.manual){selected.name=this.value||search.value||'Otro dispositivo';updateSpec();draw();}});
 $('smc-width').addEventListener('input',updateManual);$('smc-height').addEventListener('input',updateManual);
 file.addEventListener('change',function(){
  var f=this.files&&this.files[0];if(!f)return;
  if(f.size>15*1024*1024){say('La imagen supera los 15 MB. Selecciona una más ligera.');this.value='';return;}
  if(!/^image\/(jpeg|png|webp)$/.test(f.type)){say('Formato no compatible. Selecciona JPG, PNG o WEBP.');this.value='';return;}
  var reader=new FileReader();say('Cargando fotografía…');
  reader.onerror=function(){say('No se pudo leer la fotografía. Intenta de nuevo.');};
  reader.onload=function(){
   var img=new Image();img.onload=function(){
    photo=img;sourceFile=f;zoom=1;panX=0;panY=0;$('smc-zoom').value=100;$('smc-zoom-value').textContent='100%';
    $('smc-file-name').textContent=f.name;$('smc-empty').hidden=true;draw();
    say('Fotografía visible en la carcasa. Arrástrala para ajustar el encuadre.');
   };img.onerror=function(){say('No se pudo visualizar la imagen. Prueba con JPG o PNG.');};img.src=reader.result;
  };reader.readAsDataURL(f);
 });
 $('smc-zoom').addEventListener('input',function(){zoom=Number(this.value)/100;$('smc-zoom-value').textContent=this.value+'%';draw();});
 $('smc-reset').addEventListener('click',function(){zoom=1;panX=0;panY=0;$('smc-zoom').value=100;$('smc-zoom-value').textContent='100%';draw();say('Fotografía centrada.');});
 canvas.addEventListener('pointerdown',function(e){if(!photo)return;dragging=true;lastX=e.clientX;lastY=e.clientY;if(canvas.setPointerCapture)canvas.setPointerCapture(e.pointerId);});
 canvas.addEventListener('pointermove',function(e){if(!dragging)return;var r=canvas.getBoundingClientRect();if(!r.width||!r.height)return;panX+=(e.clientX-lastX)*canvas.width/r.width;panY+=(e.clientY-lastY)*canvas.height/r.height;lastX=e.clientX;lastY=e.clientY;draw();});
 ['pointerup','pointercancel','lostpointercapture'].forEach(function(ev){canvas.addEventListener(ev,function(){dragging=false;});});
 function exportPng(){if(!photo){say('Primero selecciona una fotografía.');return null;}draw();try{return canvas.toDataURL('image/png');}catch(e){say('No se pudo preparar el PNG.');return null;}}
 function download(data){var a=document.createElement('a');a.href=data;a.download='diseno-funda-'+normalizeText(selected.name)+'.png';root.appendChild(a);a.click();a.remove();}
 $('smc-download').addEventListener('click',function(){var data=exportPng();if(data){download(data);say('Diseño descargado.');}});
 function dataUrlAsFile(data,name){
  var parts=data.split(','),mime=(parts[0].match(/:(.*?);/)||[])[1]||'image/png';
  var binary=atob(parts[1]),bytes=new Uint8Array(binary.length);
  for(var i=0;i<binary.length;i++)bytes[i]=binary.charCodeAt(i);
  return new File([bytes],name,{type:mime});
 }
 function downloadOriginal(file){
  if(!file||!window.URL||!URL.createObjectURL)return;
  var objectUrl=URL.createObjectURL(file),a=document.createElement('a');
  a.href=objectUrl;a.download=file.name||'fotografia-original.jpg';a.style.display='none';
  root.appendChild(a);a.click();a.remove();
  setTimeout(function(){URL.revokeObjectURL(objectUrl);},10000);
 }
 $('smc-whatsapp').addEventListener('click',function(e){
  e.preventDefault();
  var modelName=selected?selected.name:'modelo por confirmar';
  var note='Hola, SKIN MÓVIL. Quiero cotizar una funda personalizada para este dispositivo: '+modelName+'. Te comparto la vista previa de cómo quedaría la carátula y también la fotografía original utilizada. ¿Me confirman disponibilidad y compatibilidad?';
  var data=photo?exportPng():null;
  var chatUrl='https://wa.me/573052006262?text='+encodeURIComponent(note);
  if(data&&sourceFile&&typeof File!=='undefined'&&navigator.share&&navigator.canShare){
   try{
    var previewFile=dataUrlAsFile(data,'vista-previa-funda-'+normalizeText(modelName)+'.png');
    var filesToShare=[previewFile,sourceFile];
    if(navigator.canShare({files:filesToShare})){
     say('Selecciona WhatsApp en el menú de compartir y envía las dos imágenes al chat de SKIN MÓVIL (+57 305 200 6262).');
     navigator.share({title:'Funda personalizada - '+modelName,text:note,files:filesToShare}).then(function(){
      say('Se compartieron las imágenes. Modelo: '+modelName+'.');
     }).catch(function(err){
      if(err&&err.name==='AbortError'){say('Se canceló el envío. No se enviaron las imágenes.');return;}
      say('No fue posible compartir los dos archivos desde este navegador. Abriendo el chat para adjuntarlos manualmente.');
      window.open(chatUrl,'_blank','noopener');
      download(data);downloadOriginal(sourceFile);
     });
     return;
    }
   }catch(err){}
  }
  window.open(chatUrl,'_blank','noopener');
  if(data)download(data);
  if(sourceFile)downloadOriginal(sourceFile);
  say(data&&sourceFile
   ?'Se abrió el chat de SKIN MÓVIL (+57 305 200 6262). Adjunta los dos archivos descargados: la vista previa y la fotografía original. Modelo: '+modelName+'.'
   :'Se abrió el chat de SKIN MÓVIL (+57 305 200 6262). Modelo: '+modelName+'. Selecciona una fotografía para poder adjuntar las dos imágenes.');
 });
 renderModels(true);
 var defaultPhone=(models.Apple||[]).find(function(m){return m[0]==='iPhone 14 Pro';});
 if(defaultPhone){brand.value='Apple';choose(defaultPhone);}
 say('Personalizador listo. Elige una marca, selecciona un modelo y carga tu fotografía.');
 return true;
}
function watchForDesigner(){
 if(startDesigner())return;
 if(document.documentElement && window.MutationObserver){
  var obs=new MutationObserver(function(){if(startDesigner())obs.disconnect();});
  obs.observe(document.documentElement,{childList:true,subtree:true});
 }
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',watchForDesigner,{once:true});
else watchForDesigner();
window.addEventListener('load',watchForDesigner,{once:true});
setTimeout(watchForDesigner,800);
setTimeout(watchForDesigner,2200);
})();