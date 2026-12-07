<div class="blog-comments" style="max-width:720px; margin: 0 auto;">
  <?php require_once dirname(__DIR__) . '/security/form_shield.php'; echo rt_form_shield_fields('comments'); ?>
  <div class="section-label">Comments</div>
  <h3>Leave a comment</h3>
  <p class="blog-comments-intro">Share your thoughts, questions, or experience with this chocolate science topic.</p>
  <div class="form-group">
    <label class="form-label" for="blog-comment-name">Name</label>
    <input id="blog-comment-name" class="form-input" type="text" placeholder="Your name" />
  </div>
  <div class="form-group">
    <label class="form-label" for="blog-comment-text">Comment</label>
    <textarea id="blog-comment-text" class="form-input form-textarea" rows="5" placeholder="Write your comment here..."></textarea>
  </div>
  <button class="btn-primary" type="button" style="justify-content:center;" onclick="submitBlogComment()">Post Comment</button>
  <p id="blog-comment-note" class="blog-comment-note" style="margin-top:12px;"></p>
  <div id="blog-comments-list" class="blog-comments-list"></div>
</div>
