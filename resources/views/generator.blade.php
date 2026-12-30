@extends('layouts.app')
@section('content')
@php($downloadMessage = \App\Models\Setting::where('key', 'download_message')->value('value') ?: 'Your card is ready.')
<main class="container">
    <h1>Create: {{ $template->name }}</h1>
    <div class="generator">
        <div class="preview"><canvas id="canvas" width="1080" height="1080"></canvas></div>
        <div class="panel">
            <label>1. Upload photo</label><input id="photo" type="file" accept="image/*">
            <label>2. Card text</label><input id="text" maxlength="80" value="MY PHOTO CARD">
            <label>3. Font</label><select id="font">
                @foreach($fonts as $font)<option value="{{ $font->family }}">{{ $font->name }}</option>@endforeach
                @if($fonts->isEmpty())<option value="Arial">Arial</option>@endif
            </select>
            <label>4. Text color</label><input id="color" type="color" value="#ffffff">
            <label>5. Text size</label><input id="size" type="range" min="30" max="120" value="72">
            <label>6. Background asset</label><select id="asset"><option value="">None</option>@foreach($assets as $asset)<option value="{{ asset('storage/'.$asset->file_path) }}">{{ $asset->name }}</option>@endforeach</select>
            <button id="download" class="btn" style="margin-top:24px;width:100%">Download PNG</button>
            <p id="status"></p>
            <form id="save-form" method="POST" action="{{ route('cards.store') }}" enctype="multipart/form-data" style="display:none">
                @csrf<input name="template_id" value="{{ $template->id }}"><input name="photo_path" id="photo-path"><input name="customizations" id="customizations"><input id="output" name="output" type="file">
            </form>
        </div>
    </div>
</main>
<script>
const canvas=document.getElementById('canvas'),ctx=canvas.getContext('2d');
const template=new Image(),photo=new Image();template.crossOrigin='anonymous';photo.crossOrigin='anonymous';
const asset=new Image();asset.crossOrigin='anonymous';template.src=@json(asset('storage/'.$template->image_path));let photoPath='',photoUrl='';
function cover(img){const scale=Math.max(canvas.width/img.width,canvas.height/img.height),w=img.width*scale,h=img.height*scale;ctx.drawImage(img,(canvas.width-w)/2,(canvas.height-h)/2,w,h)}
function draw(){ctx.clearRect(0,0,1080,1080);ctx.fillStyle='#eeeeee';ctx.fillRect(0,0,1080,1080);if(photo.complete&&photo.naturalWidth)cover(photo);if(asset.complete&&asset.naturalWidth)cover(asset);if(template.complete&&template.naturalWidth)ctx.drawImage(template,0,0,1080,1080);ctx.fillStyle=document.getElementById('color').value;ctx.font=`bold ${document.getElementById('size').value}px ${document.getElementById('font').value}`;ctx.textAlign='center';ctx.textBaseline='middle';ctx.shadowColor='rgba(0,0,0,.55)';ctx.shadowBlur=12;ctx.fillText(document.getElementById('text').value,540,930)}
template.onload=draw;photo.onload=draw;asset.onload=draw;
['text','font','color','size'].forEach(id=>document.getElementById(id).addEventListener('input',draw));
document.getElementById('asset').onchange=e=>{asset.src=e.target.value||'';draw()};
document.getElementById('photo').onchange=async e=>{const fd=new FormData();fd.append('photo',e.target.files[0]);fd.append('_token',document.querySelector('meta[name=csrf-token]').content);document.getElementById('status').textContent='Uploading...';const r=await fetch(@json(route('photo.upload')),{method:'POST',body:fd});const d=await r.json();if(!r.ok){document.getElementById('status').textContent=d.message||'Upload failed';return}photoPath=d.path;photoUrl=d.url;photo.src=photoUrl;document.getElementById('status').textContent='Photo ready.'};
document.getElementById('download').onclick=async()=>{if(!photoPath){document.getElementById('status').textContent='Upload a photo first.';return}document.getElementById('status').textContent=@json($downloadMessage);draw();const blob=await new Promise(resolve=>canvas.toBlob(resolve,'image/png'));const dt=new DataTransfer();dt.items.add(new File([blob],'card.png',{type:'image/png'}));document.getElementById('output').files=dt.files;document.getElementById('photo-path').value=photoPath;document.getElementById('customizations').value=JSON.stringify({text:document.getElementById('text').value,font:document.getElementById('font').value,color:document.getElementById('color').value,size:document.getElementById('size').value});document.getElementById('save-form').submit()};
draw();
</script>
@endsection
