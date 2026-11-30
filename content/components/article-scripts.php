<script>
        // Reading Progress Bar
        window.addEventListener('scroll', function() {
            var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            var scrolled = (winScroll / height) * 100;
            var bar = document.getElementById("readingProgressBar");
            if (bar) bar.style.width = scrolled + "%";
        });

        // Copy Current Link Helper
        function copyCurrentLink() {
            var dummy = document.createElement('input');
            document.body.appendChild(dummy);
            dummy.value = window.location.href;
            dummy.select();
            document.execCommand('copy');
            document.body.removeChild(dummy);
            
            var msg = document.getElementById('copySuccessMsg');
            if (msg) {
                msg.style.display = 'inline';
                setTimeout(function() { msg.style.display = 'none'; }, 2500);
            }
        }

        // Auto-generate Table of Contents (TOC) if H2 or H3 tags exist
        document.addEventListener("DOMContentLoaded", function() {
            var body = document.querySelector(".article-body");
            if (!body) return;

            var headings = body.querySelectorAll("h2, h3");
            if (headings.length >= 2) {
                var tocContainer = document.getElementById("tocContainer");
                var tocList = document.getElementById("tocList");
                
                headings.forEach(function(h, idx) {
                    var id = h.id || ("section-" + (idx + 1));
                    h.id = id;
                    
                    var li = document.createElement("li");
                    if (h.tagName.toLowerCase() === 'h3') {
                        li.className = "toc-h3";
                    }
                    var a = document.createElement("a");
                    a.href = "#" + id;
                    a.textContent = h.textContent.trim();
                    li.appendChild(a);
                    tocList.appendChild(li);
                });

                if (tocContainer) tocContainer.style.display = "block";
            }
        });
    </script>
