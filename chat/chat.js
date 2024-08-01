var express = require("express");
const socket = require("socket.io");
const https = require("https");
const path = require("path");
const fs = require("fs");
const cors = require("cors");

const DomainName = "127.0.0.1";
const privateKeyPath = "/etc/letsencrypt/live/" + DomainName + "/privkey.pem";
const certificatePath =
  "/etc/letsencrypt/live/" + DomainName + "/fullchain.pem";

const privateKey = fs.readFileSync(
  path.resolve(__dirname, privateKeyPath),
  "utf8"
);
const certificate = fs.readFileSync(
  path.resolve(__dirname, certificatePath),
  "utf8"
);

const credentials = { key: privateKey, cert: certificate };

// TODO: use corsOptions
const corsOptions = {
  origin: "https://" + DomainName,
  optionsSuccessStatus: 200, // Some legacy browsers (IE11, various SmartTVs) choke on 204
};

var application = express();
const server = https.createServer(credentials, application);

application.use(express.static("public_html"));
application.use(cors(corsOptions));

var sio = socket(server, {
  cors: corsOptions,
});

sio.on("connection", function (visitor) {
  console.log("we have a new visitor as id=>", visitor.id);

  visitor.on("message", function (data) {
    sio.sockets.emit("new_msg", data);
  });
  visitor.on("fileMessage", function (data) {
    sio.sockets.emit("fileMessage", data);
  });
  visitor.on("deletemessageid", function (data) {
    sio.sockets.emit("new_deletemessageid", data);
  });

  visitor.on("borad", function (data) {
    visitor.broadcast.emit("new_borad", data);
  });

  visitor.on("sharingId", function (data) {
    visitor.broadcast.emit("sharingId", data);
  });

  visitor.on("sharingIdForimage", function (data) {
    visitor.sockets.emit("sharingIdForimage", data);
  });
});

application.post("/send-action-data", async (req, res) => {
  try {
    sio.emit("action", {
      action_type: parseInt(req.body.action_type),
      class_id: req.body.class_id,
      course_type: req.body.course_type,
      class_type: req.body.class_type,
    });
    return res.json({ status: 200, message: "success" });
  } catch (error) {
    return res.json({ status: 404, error: error });
  }
});

server.listen(5000, function () {
  console.log("Your Server Is runing at http:/localhost:5000");
});
