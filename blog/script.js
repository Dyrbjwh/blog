function addComment(postId) {
    let text = document.getElementById("comment-text").value;

    fetch("add_comment.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "post_id=" + postId + "&content=" + encodeURIComponent(text)
    })
    .then(res => res.json())
    .then(data => {

        let div = document.createElement("div");
        div.style.border = "1px solid #ccc";
        div.style.margin = "5px";
        div.style.padding = "5px";

        div.innerHTML = `
            <b>${data.name}</b><br>
            ${data.content}<br>
            <small>${data.date}</small>
        `;

        document.getElementById("comments").prepend(div);
        document.getElementById("comment-text").value = "";
    });
}

function likePost(id) {
    fetch("like.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "type=post&id=" + id
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("post-likes").innerText = data;
    });
}

function likeComment(id) {
    fetch("like.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "type=comment&id=" + id
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("like-c-" + id).innerText = data;
    });
}