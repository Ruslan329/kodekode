<!-- Include stylesheet -->
<link href="quill.snow.css" rel="stylesheet" />

<!-- Create the editor container -->
<div id="editor">
  <p>57657645756576</p>
  <p>Some initial <strong>bold</strong> text</p>
  <p><br /></p>
 
</div>

<!-- Include the Quill library -->
<script src="quill.js"></script>

<!-- Initialize Quill editor -->
<script>
  const quill = new Quill('#editor', {
    theme: 'snow'
  });
</script>