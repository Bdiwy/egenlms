{{-- @permission('system-settings') --}}

@extends('management.layouts.app')
@section('styles')
@endsection


@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Whatsapp Settings</h5>
            </div>
            <div class="card-body">
                <img class="card-img-top mb-3"
                    src=""
                    alt="Whatsapp QR Code" style="width:400px" height="350" />

                <p class="card-text fw-bolder">
                    Status: <span class="badge bg-label-danger fw-bolder">Disconnected</span>
                </p>
                <a href="javascript:void(0)" class="btn btn-outline-success">Connect</a>
                <a href="javascript:void(0)" class="btn btn-outline-danger">Disconnect</a>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const {
            Client,
            LocalAuth
        } = require("whatsapp-web.js");
        const express = require("express");
        const http = require("http");
        const WebSocket = require("ws");

        const app = express();
        const server = http.createServer(app);
        const wss = new WebSocket.Server({
            server
        });

        // app.use(express.static("public"));

        const client = new Client({
            puppeteer: {
                headless: false,
            },
            authStrategy: new LocalAuth(), // saves session
        });

        client.on("qr", (qr) => {
            // Send the QR code data to the browser using WebSocket
            wss.clients.forEach((client) => {
                if (client.readyState === WebSocket.OPEN) {
                    client.send(JSON.stringify({
                        qr
                    }));
                }
            });

        });

        client.on("disconnected", () => {

        })

/*
        client.on("ready", () => {
            let userChats;
            userChats = client.getChats(); // get all user chats
            let searchResult = userChats.then((chats) =>
                chats.find((chat) => chat.name === "asdasd")
            );
            let alt_group = userChats.then((chats) =>
                chats.find((chat) => chat.name === "Test")
            );
            searchResult.then((result) => {
                if (result !== undefined) {
                    result.sendMessage("This is a test");
                } else {
                    alt_group.then((chat) => {
                        chat.sendMessage(`Message`);
                    });
                }
            });
        });
*/
        client.initialize();

        server.listen(3000, () => {
            console.log("Server is running on port 3000");
        });
    </script>
@endsection
{{-- @endpermission --}}
