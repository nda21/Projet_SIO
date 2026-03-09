const canvas = document.getElementById('game');
const ctx = canvas.getContext('2d');
let W = 800, H = 480;
function resize(){
  const ratio = W/H;
  const maxW = Math.min(window.innerWidth - 40, 1200);
  const cw = Math.min(maxW, window.innerWidth - 40);
  canvas.width = cw;
  canvas.height = Math.round(cw / ratio);
}
window.addEventListener('resize', resize);
resize();

// Game state
let keys = {};
let score = 0;
let highscore = Number(localStorage.getItem('platformer_high') || 0);
document.getElementById('highscore').textContent = 'Best: ' + highscore;

// Player
const player = {
  x: 60, y: 0, w: 28, h: 40,
  vx: 0, vy: 0,
  speed: 200, jumpPower: 480, onGround: false
};

// Camera offset
let camX = 0;

// Platforms
let platforms = [];
function makeLevel(){
  platforms = [];
  // ground
  platforms.push({x:-1000, y: H - 40, w: 3000, h: 40});
  // random platforms
  for(let i=0;i<12;i++){
    const x = 200 + i*220 + (Math.random()*120 - 60);
    const y = H - 120 - (Math.random()*240);
    platforms.push({x,y,w:140,h:16});
  }
}

// Enemy
let enemies = [];
function spawnEnemies(){
  enemies = [];
  for(let i=0;i<4;i++){
    const p = platforms[3 + i*2];
    if(!p) continue;
    enemies.push({x:p.x + 20, y:p.y - 24, w:28, h:28, dir:1, speed:60, left:p.x, right:p.x + p.w - 40});
  }
}

function reset(){
  score = 0;
  player.x = 60; player.y = H - 200; player.vx = 0; player.vy = 0;
  camX = 0;
  makeLevel();
  spawnEnemies();
  document.getElementById('overlay').classList.add('hidden');
}

reset();

// input
window.addEventListener('keydown', e=>{ keys[e.key]=true; });
window.addEventListener('keyup', e=>{ keys[e.key]=false; });

// touch controls
const touchControls = document.getElementById('touch-controls');
function enableTouchIfNeeded(){
  if(('ontouchstart' in window) || navigator.maxTouchPoints){
    touchControls.classList.remove('hidden');
    document.getElementById('leftBtn').addEventListener('touchstart', ()=>keys['ArrowLeft']=true);
    document.getElementById('leftBtn').addEventListener('touchend', ()=>keys['ArrowLeft']=false);
    document.getElementById('rightBtn').addEventListener('touchstart', ()=>keys['ArrowRight']=true);
    document.getElementById('rightBtn').addEventListener('touchend', ()=>keys['ArrowRight']=false);
    document.getElementById('jumpBtn').addEventListener('touchstart', ()=>{keys[' ']=true});
    document.getElementById('jumpBtn').addEventListener('touchend', ()=>{keys[' ']=false});
  }
}
enableTouchIfNeeded();

function rectsOverlap(a,b){
  return a.x < b.x + b.w && a.x + a.w > b.x && a.y < b.y + b.h && a.y + a.h > b.y;
}

let last = performance.now();
let running = true;
function loop(now){
  const dt = Math.min(0.035, (now - last)/1000);
  last = now;
  update(dt);
  render();
  if(running) requestAnimationFrame(loop);
}
requestAnimationFrame(loop);

function update(dt){
  // controls
  let left = keys['ArrowLeft'] || keys['a'];
  let right = keys['ArrowRight'] || keys['d'];
  let jump = keys[' '] || keys['ArrowUp'] || keys['w'];

  if(left) player.vx = -player.speed;
  else if(right) player.vx = player.speed;
  else player.vx = 0;

  // gravity
  player.vy += 1400 * dt;
  // jump
  if(jump && player.onGround){ player.vy = -player.jumpPower; player.onGround = false; }

  // integrate
  player.x += player.vx * dt;
  player.y += player.vy * dt;

  // collisions with platforms
  player.onGround = false;
  const pad = {x:player.x, y:player.y, w:player.w, h:player.h};
  for(const p of platforms){
    const plat = {x:p.x, y:p.y, w:p.w, h:p.h};
    if(rectsOverlap(pad, plat)){
      // simple resolution - only from top
      if(player.vy > 0 && (player.y + player.h - player.vy*dt) <= p.y){
        player.y = p.y - player.h;
        player.vy = 0;
        player.onGround = true;
      } else if(player.vx > 0 && (player.x + player.w - player.vx*dt) <= p.x){
        player.x = p.x - player.w;
        player.vx = 0;
      } else if(player.vx < 0 && (player.x - player.vx*dt) >= p.x + p.w){
        player.x = p.x + p.w;
        player.vx = 0;
      }
    }
  }

  // update enemies
  for(const e of enemies){
    e.x += e.dir * e.speed * dt;
    if(e.x < e.left){ e.x = e.left; e.dir = 1; }
    if(e.x > e.right){ e.x = e.right; e.dir = -1; }
    // collision with player
    if(rectsOverlap(e, player)) gameOver();
  }

  // camera follows player
  camX = Math.max(0, player.x - 150);

  // score increases with x progress
  score = Math.max(score, Math.floor(player.x / 10));
  document.getElementById('score').textContent = 'Score: ' + score;

  // fell off
  if(player.y > H + 200) gameOver();
}

function gameOver(){
  running = false;
  document.getElementById('overlay').classList.remove('hidden');
  document.getElementById('finalScore').textContent = 'Score: ' + score;
  if(score > highscore){
    highscore = score; localStorage.setItem('platformer_high', highscore);
    document.getElementById('highscore').textContent = 'Best: ' + highscore;
  }
}

document.getElementById('restartBtn').addEventListener('click', ()=>{
  running = true; reset(); last = performance.now(); requestAnimationFrame(loop);
});

function render(){
  const pixelRatio = window.devicePixelRatio || 1;
  const cw = canvas.width; const ch = canvas.height;
  ctx.clearRect(0,0,cw,ch);

  // scale world to canvas
  const scale = cw / W;
  ctx.save();
  ctx.scale(scale, scale);
  ctx.translate(-camX, 0);

  // draw platforms
  for(const p of platforms){
    ctx.fillStyle = '#8b5a2b';
    ctx.fillRect(p.x, p.y, p.w, p.h);
  }

  // draw enemies
  for(const e of enemies){
    ctx.fillStyle = '#e74c3c';
    ctx.fillRect(e.x, e.y, e.w, e.h);
  }

  // draw player
  ctx.fillStyle = '#ffdd57';
  ctx.fillRect(player.x, player.y, player.w, player.h);

  // simple eyes
  ctx.fillStyle = '#000';
  ctx.fillRect(player.x + 6, player.y + 10, 4, 4);
  ctx.fillRect(player.x + 18, player.y + 10, 4, 4);

  ctx.restore();
}
