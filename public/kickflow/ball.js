const $=(selector,root)=>root.querySelector(selector);
/* KickFlow match ball. Truncate an icosahedron, project its 32 panels onto the sphere,
   and cache the material and normal field on a cube for the software ray caster. */
const matchBall=(()=>{
const pi=Math.PI,tau=pi*2, cos=Math.cos,sin=Math.sin;
const dot=(a,b)=>a[0]*b[0]+a[1]*b[1]+a[2]*b[2];
const cross=([a,b,c],[x,y,z])=>[b*z-c*y,c*x-a*z,a*y-b*x];
const unit=a=>{let l=Math.sqrt(dot(a,a));return a.map(n=>n/l)};
const sub=(a,b)=>a.map((x,i)=>x-b[i]);
const avg=vs=>[0,1,2].map(j=>vs.reduce((a,b)=>a+b[j],0)/vs.length);
const side=576,faceSize=480,half=faceSize/2;
let cube,dispose=()=>{},paused=matchMedia('(prefers-reduced-motion: reduce)').matches;
function panels(){
 const phi=(1+Math.sqrt(5))/2,v=[],polys=[];
 for(let a of [-1,1])for(let b of [-phi,phi])v.push([0,a,b],[a,b,0],[b,0,a]);
 const adjacent=(i,j)=>Math.abs(dot(v[i],v[j])-phi)<1e-5;
 const corner=(i,j)=>v[i].map((x,k)=>(2*x+v[j][k])/3);
 for(let i=0;i<12;i++){
  const ring=v.map((_,j)=>j).filter(j=>adjacent(i,j));
  polys.push(ring.map(j=>corner(i,j)));
  for(let j of ring)for(let k of ring)if(i<j&&j<k&&adjacent(j,k)){
   polys.push([corner(i,j),corner(i,k),corner(k,i),corner(k,j),corner(j,k),corner(j,i)]);
  }
 }
 let base=polys.find(p=>p.length===6);
 let Z=unit(avg(base)),Y=unit(sub(avg(base.slice(0,2)),avg(base))),X=cross(Y,Z);
 const orient=v=>[dot(X,v),dot(Y,v),dot(Z,v)];
 return polys.map(p=>{
  let m=avg(p),n=unit(m),up=unit(sub(avg(p.slice(0,2)),m));
  let dist=dot(m,n),r=Math.hypot(...sub(p[0],m)),hex=p.length===6;
  
  if(!hex){
   const x=unit(sub(p[0],m)),y=cross(n,x);
   p.sort((a,b)=>Math.atan2(dot(a,y),dot(a,x))-Math.atan2(dot(b,y),dot(b,x)));
   up=unit(sub(avg(p.slice(0,2)),m));
  }
  const id=!hex?0:Math.abs(dot(n,Z))>.99?1:Math.abs(dot(n,Z))>.6?2:3;
  return {n:orient(n).map(v=>v/dist),up:orient(up),right:orient(cross(up,n)),r,id};
 });
}
function panelArt(kind){
 const c=document.createElement('canvas'); c.width=c.height=faceSize;
 const g=c.getContext('2d',{willReadFrequently:true}),h=half;
 g.translate(h,h);g.scale(h,h);
 const fill=color=>{g.fillStyle=color;g.fill()},stroke=(color,w)=>{g.strokeStyle=color;g.lineWidth=w;g.stroke()};
 const poly=(s,r,rot=0)=>{g.beginPath();for(let i=0;i<s;i++){let t=(i+.5)*tau/s+rot;g.lineTo(sin(t)*r,-cos(t)*r)}g.closePath()};
 const path=s=>new Path2D(s);
 const paint=(s,color)=>{g.fillStyle=color;g.fill(path(s))};
 const line=(s,color,w)=>{g.lineWidth=w;g.strokeStyle=color;g.stroke(path(s))};
 const dark='#062d30',teal='#00605b',gold='#daba74',cream='#f8f5e7';
 g.fillStyle=cream;g.fillRect(-1,-1,2,2);
 if(kind===0){
  g.fillStyle=dark;g.fillRect(-1,-1,2,2);
  for(let i=0;i<5;i++){
   const grad=g.createLinearGradient(0,-.83,.35,-.02);grad.addColorStop(0,'#16857b');grad.addColorStop(1,'#003d3a');
   paint('M-.58 -.85 L.58 -.85 Q.16 -.59 -.02 -.08 Q.03 -.53 -.58 -.85',grad);
   paint('M-.59 -.82 Q-.2 -.78 .08 -.36 Q-.21 -.61 -.59 -.62Z',cream);
   line('M-.47 -.8 Q-.15 -.67 .04 -.39',gold,.024);
   for(let l=0;l<6;l++)line('M'+(-.11+l*.064)+' -.82 l-.15 .144','#a5dfc98c',.012);
   g.rotate(tau/5);
  }
  poly(5,.184);fill(dark);stroke(gold,.022);
  poly(5,.1);fill('#0b605b');
 }else{
  for(let i=0;i<3;i++){
   const grad=g.createLinearGradient(-.6,-.6,.5,-.67);grad.addColorStop(0,'#00736c');grad.addColorStop(.72,'#004643');grad.addColorStop(1,dark);
   paint('M-.55 -.91L.58 -.91L.84 -.43 Q.45 -.73 -.14 -.60 Q-.56 -.5 -.92 -.02 Q-.86 -.46 -.55 -.91',grad);
   paint('M-.56 -.9L.18 -.9 Q-.51 -.83 -.82 -.34 L-.95 -.04 Z',dark);
   paint('M-.52 -.89 Q-.06 -.59 .84 -.44 Q.28 -.71 .35 -.9Z','#082d31');
   paint('M-.48 -.9 Q-.14 -.7 .35 -.7 Q-.22 -.77 -.28 -.91Z','#67baa2');
   line('M-.78 -.24 Q-.27 -.89 .6 -.55 Q.73 -.51 .92 -.22',gold,.023);
   line('M.13 -.88 Q.63 -.65 .91 -.18',gold,.021);
   for(let j=0;j<9;j++){
    g.save();g.translate(-.65+j*.049,-.31-j*.037+j*j*.0018);g.rotate(-.64);
    g.fillStyle=j%3===0?'#126759':'#57a797';g.fillRect(0,0,.019,.088-j*.007);g.restore()
   }
   g.rotate(tau/3)
  }
  function label(str,size,weight,y,color){
   g.save();g.scale(.01,.01);g.font=weight+' '+size+'px Poppins,sans-serif';g.textAlign='center';g.fillStyle=color;g.fillText(str,0,y,112);g.restore()
  }
  if(kind===1){
   paint('M-.19 -.18 L-.047 -.36 L.067 -.36 L-.078 -.18 Z M-.043 -.18 L.103 -.36 L.204 -.36 L.065 -.18Z',dark);
   label('KickFlow',25,900,5,dark);label('F U T S A L',6.6,700,17,teal);
   line('M-.16 .237 H.16',gold,.016);
  }else if(kind===2){
   g.beginPath();g.arc(0,0,.243,0,tau);stroke('#917643',.012);
   poly(5,.123);fill(dark);
   for(let i=0;i<5;i++){paint('M0 -.21 L-.046 -.156 L.046 -.156Z',teal);g.rotate(tau/5)}
  }else{
   label('KF',25,900,3,dark);label('04   /   PRO',6,600,14,teal);
   line('M-.13 .2 H.13',gold,.012);
  }
 }
 return g.getImageData(0,0,faceSize,faceSize).data;
}
function bake(){
 const faces=panels(),art=[0,1,2,3].map(panelArt);
 const S=side,span=S*S,colors=new Uint8ClampedArray(span*6*4),bumps=new Int8Array(colors.length);
 const axes=new Float64Array(32*3);
 faces.forEach((f,i)=>axes.set(f.n,3*i));
 let seed=618;
 const rnd=()=>((seed=Math.imul(1664525,seed)+1013904223|0)>>>0)/4294967296;
 const normals=[5,6].map(s=>Array.from({length:s},(_,i)=>[sin(i*tau/s),cos(i*tau/s)]));
 for(let plane=0;plane<6;plane++)for(let j=0;j<S;j++)for(let i=0;i<S;i++){
  const u=(i+.5)*2/S-1,v=(j+.5)*2/S-1,sg=plane%2===0?1:-1;
  const x=plane<2?sg:u,y=plane<2?u:plane<4?sg:v,z=plane<4?v:sg;
  let best=0,index=0;
  for(let k=0;k<96;k+=3){
   let a=x*axes[k]+y*axes[k+1]+z*axes[k+2];if(a>best){best=a;index=k}
  }
  const f=faces[index/3],R=f.right,U=f.up,d=1/(f.r*best);
  let a=(x*R[0]+y*R[1]+z*R[2])*d,b=(x*U[0]+y*U[1]+z*U[2])*d;
  const edges=normals[f.id?1:0];let edge=0,ex=0,ey=0;
  for(let k=0;k<edges.length;k++){
   const e=edges[k],v=a*e[0]+b*e[1];if(v>edge){edge=v;ex=e[0];ey=e[1]}
  }
  const t=(f.id?.8660254:.809017)-edge;
  const depth=Math.max(0,1-t/.052),valley=Math.max(0,1-t/.014);
  const pix=art[f.id],o=((Math.min(faceSize-1,Math.max(0,(1-b)*half|0))*faceSize)+Math.min(faceSize-1,Math.max(0,(1+a)*half|0)))*4;
  const p=4*(plane*span+j*S+i);
  const grain=rnd()-.5,fx=sin(234*a+sin(b*33)*.34),fy=cos(209*b+fx*.42);
  const oc=(1-.48*depth**3-.43*valley)*(1+grain*.055+fx*fy*.027);
  colors[p]=pix[o]*oc;colors[p+1]=pix[o+1]*oc;colors[p+2]=pix[o+2]*oc;
  colors[p+3]=pix[o]<80?1:pix[o+1]-pix[o+2]>47?2:0;
  const slope=.52*depth*depth+.048*edge**4;
  let sx=ex*slope+.016*a+fx*.023+(rnd()-.5)*.038,sy=ey*slope+.016*b+fy*.023+(rnd()-.5)*.038;
  for(let k=0;k<3;k++)bumps[p+k]=Math.round((R[k]*sx+U[k]*sy)*210);
 }
 return {colors,bumps}
}
function projector(canvas,size){
 const ctx=canvas.getContext('2d',{alpha:true});
 canvas.width=canvas.height=size;
 const image=ctx.createImageData(size,size),out=image.data,view=new Float32Array(size*size*3),ranges=[];
 const r=size*.5-1,mid=size*.5;
 for(let j=0;j<size;j++){
  let start=size,end=0;
  for(let i=0;i<size;i++){
   let x=(i+.5-mid)/r,y=(mid-j-.5)/r,z=1-x*x-y*y;
   if(z<0)continue;
   start=Math.min(start,i);end=i+1;
   let k=3*(j*size+i);z=Math.sqrt(z);
   const magnify=.89+.11*(1-z);
   view[k]=x*magnify;view[k+1]=y*magnify;view[k+2]=Math.sqrt(1-(1-z*z)*magnify*magnify);
   out[4*(j*size+i)+3]=Math.min(255,255*(1.2+z*z*r)/2);
  }
  ranges.push([start+size*j,end+size*j]);
 }
 const S=side,span=S*S,half=S/2-.0001,{colors:C,bumps:B}=cube;
 return function draw(yaw,pitch,roll){
  const cy=cos(yaw),sy=sin(yaw),cx=cos(pitch),sx=sin(pitch),cz=cos(roll),sz=sin(roll);
  const a=cz*cy-sz*sx*sy,b=sz*cy+cz*sx*sy,c=-cx*sy,d=-sz*cx,e=cz*cx,f=sx,g=cz*sy+sz*sx*cy,h=sz*sy-cz*sx*cy,k=cx*cy;
  for(let j=0;j<size;j++){
   const row=ranges[j];
   for(let i=row[0];i<row[1];i++){
    let X=view[i*3],Y=view[i*3+1],Z=view[i*3+2];
    const u=X*a+Y*b+Z*c,v=X*d+Y*e+Z*f,w=X*g+Y*h+Z*k,A=Math.abs(u),D=Math.abs(v),E=Math.abs(w);
    let off,p,q,m;
    if(A>=D&&A>=E){off=u>0?0:span;p=v;q=w;m=half/A}
    else if(D>=E){off=v>0?span*2:span*3;p=u;q=w;m=half/D}
    else{off=w>0?span*4:span*5;p=u;q=v;m=half/E}
    const tx=p*m+half,ty=q*m+half;
    const l=(off+(tx|0)+(ty|0)*S)*4;
    const fx=tx-(tx|0)-.5,fy=ty-(ty|0)-.5;
    const right=(tx<1||tx>S-1)?l:fx<0?l-4:l+4;
    const down=(ty<1||ty>S-1)?l:fy<0?l-4*S:l+4*S;
    const corner=right+down-l;
    const wx=Math.abs(fx),wy=Math.abs(fy),w0=(1-wx)*(1-wy),w1=wx*(1-wy),w2=(1-wx)*wy,w3=wx*wy;
    let dx=B[l]/210,dy=B[l+1]/210,dz=B[l+2]/210;
    let nx=X+dx*a+dy*d+dz*g,ny=Y+dx*b+dy*e+dz*h,nz=Z+dx*c+dy*f+dz*k;
    const inv=1/Math.sqrt(nx*nx+ny*ny+nz*nz);
    nx*=inv;ny*=inv;nz*=inv;
    const diffuse=nx*(-.52)+ny*.68+nz*.52;
    const soft=Math.min(1.04,Math.max(.08,.52+.55*diffuse));
    const shade=.21+.751*soft,edge=Math.max(0,1-Z*Z);
    const glow=edge*edge*edge*edge;
    const key=Math.max(0,-nx*.302+ny*.421+nz*.8553);
    let s=key*key;s*=s;s*=s;s*=s;
    const gloss=C[l+3]===1?.90:.36;
    const spec=gloss*(s*39+72*s*s*s*s*s);
    const rim=Math.max(0,nx*.85+ny*.43-nz*.32);
    const kicker=(rim*rim*rim*128+glow*39);
    const kick=Math.max(0,-nx*.85-ny*.42-nz*.33);
    const edgeLight=kick*kick*kick*123;
    const shadow=1-soft;
    const o=i*4;
    out[o]=(C[l]*w0+C[right]*w1+C[down]*w2+C[corner]*w3)*shade+spec+.72*kicker+.34*edgeLight;
    out[o+1]=(C[l+1]*w0+C[right+1]*w1+C[down+1]*w2+C[corner+1]*w3)*(shade+.038*shadow)+spec+kicker+edgeLight+shadow*8;
    out[o+2]=(C[l+2]*w0+C[right+2]*w1+C[down+2]*w2+C[corner+2]*w3)*(shade+.048*shadow)+spec*.97+kicker*.94+edgeLight*.94+shadow*8;
   }
  }
  ctx.putImageData(image,0,0);
 }
}
let still;
async function mount(){
 dispose();
 const hero=document.querySelector('.hero-body');
 if(!hero)return;
 const wrap=document.createElement('div');
 wrap.className='kf-orb';
 wrap.innerHTML='<div class="kf-orbit"><i></i></div><div class="kf-orbit second"></div><div class="kf-ground"></div><canvas tabindex="0" role="img" aria-label="Bola futsal KickFlow 3D. Geser atau gunakan tombol panah untuk memutar. Tekan spasi untuk menjeda."></canvas><div class="kf-control"><button type="button"></button><span><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 12h18m-5-5 5 5-5 5M8 7l-5 5 5 5"/></svg>Geser untuk memutar</span></div>';
 $('.hero-copy',hero).append(wrap);
 const cv=$('canvas',wrap),btn=$('button',wrap);
 let yaw=-.17,pitch=.085,roll=.145,velocity=0,dx=0,dy=0,drag=false,active=true,frame=0,last=0,clock=0,draw,done=false;
 let observer,resize;
 function label(){
  btn.innerHTML='<svg aria-hidden="true" viewBox="0 0 24 24">'+(paused?'<path d="M7 4 20 12 7 20Z"/>':'<path d="M6 5h4v14H6zM14 5h4v14h-4z"/>')+'</svg>';
  btn.setAttribute('aria-label',paused?'Putar animasi bola':'Jeda animasi bola');
  btn.title=btn.getAttribute('aria-label');
  wrap.classList.toggle('kf-hold',paused);
 }
 function request(){if(draw&&!done&&!frame&&active&&!document.hidden)frame=requestAnimationFrame(loop)}
 function loop(t){
  frame=0;if(!active||done||document.hidden)return;
  const dt=last?Math.min((t-last)*.001,.065):.02;
  if(last&&dt<.029&&!drag&&!paused){request();return}
  last=t;
  if(!drag&&!paused){
   clock+=dt;
   yaw+=dt*(.27+velocity);
   velocity*=Math.exp(-3.6*dt);
  }
  draw(yaw,pitch+.095*sin(clock*.84),roll+.065*sin(clock*.68));
  cv.style.transform='translateY('+(2*sin(clock*1.64))+'%)';
  wrap.style.setProperty('--rise',String(1+.10*sin(clock*1.64)));
  if(!paused&&!drag)request();
 }
 function toggle(){paused=!paused;velocity=0;last=0;label();request()}
 label();btn.onclick=toggle;
 cv.addEventListener('pointerdown',ev=>{
  if(ev.button!==0)return;drag=true;velocity=0;dx=ev.clientX;dy=ev.clientY;cv.setPointerCapture(ev.pointerId);
 });
 cv.addEventListener('pointermove',ev=>{
  if(!drag||!cv.hasPointerCapture(ev.pointerId))return;
  let m=(ev.clientX-dx)*3.25/cv.clientWidth;
  yaw+=m; pitch=Math.min(1.35,Math.max(-1.35,pitch+(ev.clientY-dy)*2.6/cv.clientHeight));
  velocity=Math.max(-5,Math.min(5,m*38));dx=ev.clientX;dy=ev.clientY;request();
 });
 cv.addEventListener('lostpointercapture',()=>{drag=false;last=0;request()});
 cv.addEventListener('keydown',ev=>{
  if(![' ','Enter','ArrowLeft','ArrowRight','ArrowUp','ArrowDown'].includes(ev.key))return;
  ev.preventDefault();
  if(ev.key===' '||ev.key==='Enter'){toggle();return}
  if(ev.key==='ArrowLeft')yaw-=.19;if(ev.key==='ArrowRight')yaw+=.19;
  if(ev.key==='ArrowUp')pitch-=.19;if(ev.key==='ArrowDown')pitch+=.19;request()
 });
 const visible=()=>{last=0;request()};
 document.addEventListener('visibilitychange',visible);
 dispose=()=>{done=true;observer?.disconnect();resize?.disconnect();document.removeEventListener('visibilitychange',visible);cancelAnimationFrame(frame)};
 await document.fonts.load('900 25px Poppins');
 if(done)return;
 if(!cube)cube=bake();
 let resolution=0;
 function size(){
  let w=cv.getBoundingClientRect().width;
  if(!w)return;
  let res=Math.round(Math.min(590,Math.max(270,w*1.5)));
  if(res!==resolution){
   resolution=res;draw=projector(cv,res);draw(yaw,pitch,roll);
   if(!still){still=cv.toDataURL('image/webp',.92);document.documentElement.style.setProperty('--kf-static','url("'+still+'")')}
   wrap.classList.add('kf-ready');request()
  }
 }
 resize=new ResizeObserver(size);resize.observe(cv);
 observer=new IntersectionObserver(entries=>{active=entries[0].isIntersecting;wrap.classList.toggle('kf-off',!active);visible()});
 observer.observe(wrap);
 size();request();
}
return {mount};
})();

matchBall.mount();