<?php
require_once __DIR__ . "/../config/db.php";
session_start();

// update template
if(isset($_POST['update_template'])){
    $id = intval($_POST['template_id']);
    $name = $_POST['name'] ?? '';
    $content = $_POST['content'] ?? '';
    if($id > 0){
        $stmt = $conn->prepare("UPDATE templates SET name=?, content=? WHERE id=?");
        $stmt->bind_param("ssi",$name,$content,$id);
        $stmt->execute();
    }
    header("Location: templates.php");
    exit;
}

// delete template
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    if($id > 0){
        $stmt = $conn->prepare("DELETE FROM templates WHERE id=?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
    }
    header("Location: templates.php");
    exit;
}

// get templates
$templates = $conn->query("SELECT * FROM templates ORDER BY created_at DESC");

// helper to render a preview with placeholders replaced for demo student
function renderTemplatePreview($content){
    $replace = [
        '{{student_name}}',
        '{{period}}',
        '{{issue_date}}',
        '{{logo}}'
    ];
    return str_replace(array_keys($replace), array_values($replace), $content);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Certificate Designer</title>
    <link rel="stylesheet" href="../assets/css/templates.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>
</head>
<body>
    <?php include __DIR__ . "/../includes/sidebar.php"; ?>

    <div class="main-content">

        <h1>Templates</h1>
        <div class="templates-grid">

            <?php while($t = $templates->fetch_assoc()): ?>
            <?php if(trim($t['content']) !== ''): ?>
            <div class="template-wrapper">

            <!-- Certificate preview -->
                <div class="certificate-preview">
                    <?= renderTemplatePreview($t['content']) ?>
                </div>

                <form method="post">
                    <input type="hidden" name="template_id" value="<?= $t['id'] ?>">
                    <textarea name="content" id="source-<?= $t['id'] ?>" class="hidden-textarea"><?= htmlspecialchars($t['content']) ?></textarea>

                    <!-- Action buttons -->
                    <div class="action-btns">
                        <button type="button" class="action-btn edit-btn" onclick="startEdit(<?= $t['id'] ?>)">Edit</button>
                        <button type="submit" name="update_template" class="action-btn save-btn" id="save-<?= $t['id'] ?>" style="display:none;">Save</button>
                        <a href="?delete=<?= $t['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Delete?')">Delete</a>
                        <a href="generate_attest.php?template_id=<?= $t['id'] ?>" class="action-btn select-btn">Select</a>
                    </div>

                    <!-- Canvas hidden until Edit clicked -->
                    <div class="canvas-container" style="display:none;">
                        <canvas id="canvas-<?= $t['id'] ?>" width="60" height="0"></canvas>
                    </div>

                    <div class="controls" id="ctrl-<?= $t['id'] ?>" style="display:none;">
                        <div class="control-row">
                            <span>Add Text:</span>
                            <button type="button" onclick="addText(<?= $t['id'] ?>)">Text Box</button>
                        </div>

                        <div class="control-row">
                            <span>Add Logo/Image:</span>
                            <input type="file" accept="image/*" onchange="addImage(<?= $t['id'] ?>, this)">
                        </div>

                        <div class="control-row">
                            <span>Add Shape:</span>
                            <select onchange="addShape(<?= $t['id'] ?>, this.value)">
                                <option value="">Select</option>
                                <option value="rectangle">Rectangle</option>
                                <option value="circle">Circle</option>
                                <option value="triangle">Triangle</option>
                                <option value="polygon">Polygon</option>
                                <option value="line">Line</option>
                            </select>
                        </div>

                        <div class="control-row">
                            <span>Font Size:</span>
                            <input type="number" min="8" max="72" value="20" onchange="setFontSize(<?= $t['id'] ?>, this.value)">
                        </div>

                        <div class="control-row">
                            <span>Text Color:</span>
                            <input type="color" onchange="setTextColor(<?= $t['id'] ?>, this.value)">
                        </div>

                        <div class="control-row">
                            <span>Fill Color:</span>
                            <input type="color" onchange="setFillColor(<?= $t['id'] ?>, this.value)">
                        </div>

                        <div class="control-row">
                            <span>Opacity:</span>
                            <input type="range" min="0.1" max="1" step="0.1" value="1" onchange="setOpacity(<?= $t['id'] ?>, this.value)">
                        </div>
                    </div>
                    <button type="submit" class="btn">Generate Attestation</button>
                </form>
            </div>
            <?php endif; ?>
            <?php endwhile; ?>

        </div>
    </div>

    <script>
        let canvases={};

        function startEdit(id){
            const wrapper = document.getElementById('canvas-'+id).parentElement;
            wrapper.style.display='block';
            if(canvases[id]) canvases[id].dispose();
            canvases[id] = new fabric.Canvas('canvas-'+id,{preserveObjectStacking:true});
            let jsonStr=document.getElementById('source-'+id).value;
            if(jsonStr) try{canvases[id].loadFromJSON(jsonStr,canvases[id].renderAll.bind(canvases[id]))}catch(e){}
            canvases[id].on('object:modified',()=>{document.getElementById('source-'+id).value=JSON.stringify(canvases[id].toJSON());});
            document.getElementById('ctrl-'+id).style.display='block';
            document.getElementById('save-'+id).style.display='inline-block';
        }

        // Add text with placeholders
        function addText(id){
            let canvas=canvases[id]; if(!canvas) return;
            let text=new fabric.IText("Student: {{student_name}} | Period: {{period}} | Issue: {{issue_date}}",{left:50,top:50,fill:'#000',fontSize:20});
            canvas.add(text); sync(id);
        }

        // Add image/logo
        function addImage(id,input){
            let canvas=canvases[id]; if(!canvas) return;
            let file=input.files[0]; if(!file) return;
            let reader=new FileReader();
            reader.onload=function(e){
                fabric.Image.fromURL(e.target.result,function(img){
                    img.scaleToWidth(150); canvas.add(img); sync(id);
                });
            };
            reader.readAsDataURL(file);
        }

        // Add shape
        function addShape(id, type){
            let canvas=canvases[id];
            if(!canvas || !type) return;
            let obj;
            switch(type){
                case 'rectangle': obj = new fabric.Rect({width:120, height:60, fill:'rgba(255,0,0,0.5)', left:50, top:50}); break;
                case 'circle': obj = new fabric.Circle({radius:50, fill:'rgba(0,0,255,0.5)', left:50, top:50}); break;
                case 'triangle': obj = new fabric.Triangle({width:80, height:80, fill:'orange', left:50, top:50}); break;
                case 'line': obj = new fabric.Line([0,0,100,0], {stroke:'black', strokeWidth:3, left:50, top:50}); break;
                case 'polygon': obj = new fabric.Polygon([{x:0,y:0},{x:50,y:100},{x:100,y:0}], {fill:'purple', left:50, top:50}); break;
            }
            if(obj){canvas.add(obj); canvas.renderAll(); sync(id);}
        }

        // Font size
        function setFontSize(id, val){
            let obj = canvases[id].getActiveObject();
            if(obj && obj.type === 'i-text'){obj.set('fontSize', parseInt(val)); canvases[id].renderAll(); sync(id);}
        }

        // Text color
        function setTextColor(id,val){
            let obj=canvases[id].getActiveObject();
            if(obj && obj.type==='i-text'){obj.set('fill',val); canvases[id].renderAll(); sync(id);}
        }

        // Fill color
        function setFillColor(id,color){
            let obj=canvases[id].getActiveObject();
            if(obj){obj.set('fill',color); canvases[id].renderAll(); sync(id);}
        }

        // Opacity
        function setOpacity(id,val){
            let obj=canvases[id].getActiveObject();
            if(obj){obj.set('opacity',val); canvases[id].renderAll(); sync(id);}
        }

        // sync to hidden textarea
        function sync(id){
            document.getElementById('source-'+id).value=JSON.stringify(canvases[id].toJSON());
        }
    </script>

</body>
</html>
