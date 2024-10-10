var app = require('express')();
var cors = require('cors')
var FetchStream = require("fetch").FetchStream;
const axios = require('axios');

const fs = require('fs');
const privateKey = fs.readFileSync('/etc/letsencrypt/archive/streekey.com/privkey5.pem', 'utf8');
const certificate = fs.readFileSync('/etc/letsencrypt/archive/streekey.com/cert5.pem', 'utf8');
const ca = fs.readFileSync('/etc/letsencrypt/archive/streekey.com/chain5.pem', 'utf8');

// /etc/letsencrypt/archive/api.streekey.com/cert1.pem
// /etc/letsencrypt/archive/api.streekey.com/chain1.pem
// /etc/letsencrypt/archive/api.streekey.com/privkey1.pem

// const privateKey = '';
// const certificate ='';
// const ca ='';
const credentials = {
    key: privateKey,
    cert: certificate,
    ca: ca
};

app.use(cors({
    methods: ["GET", "POST"],
    credentials: true,
    origin: "https://streekey.com/"
  })
);

var https = require('https');
const httpsAgent = new https.Agent({ rejectUnauthorized: false });

var server = https.createServer(credentials, app)
var io = require('socket.io')(server, { cors: { origin: '*' } });


//var http = require('http').Server(app);
//var io = require('socket.io')(http);
var moment = require('moment');

// console.log(moment(Date.now()).format("hh:mm a"),'format("hh:mm a")')

/*MySql connection*/
var connection = require('express-myconnection'),
    mysql = require('mysql');



/*app.get('', function(req, res){
  res.sendFile(__dirname + '/index.html');
});*/

var userList = [];
var typingUsers = {};




app.use(
    connection(mysql, {
        host: 'localhost',
        user: 'streekey_User',
        password: 'JJdFuxC9MTwgf',
        database: 'streekey_DB',
        debug: true //set true if you wanna see debug logger
            /*charset  : 'utf8mb4',
            collate: 'utf8mb4_unicode_ci',*/
    }, 'request')
);


var con = mysql.createConnection({
    host: 'localhost',
    user: 'streekey_User',
    password: 'JJdFuxC9MTwgf',
    database: 'streekey_DB',
    charset: 'utf8mb4',
    collate: 'utf8mb4_unicode_ci',
});


con.connect(function(err) {
    if (err) throw err;
    console.log("Connected");
});



app.get('/', (req, res) => {
    res.sendFile(__dirname + '/index.html');
});

io.on('connection', (socket) => {

    console.log("connected", socket.id);

    socket.on('joinRoom', (room) => {
        console.log('===>>>>>>>>>>>>>>>>>');
        socket.join(room);
    });

    socket.on('releaseGame', (room) => {
        console.log(room);
        io.emit('newReleaseGame',room);
    });

    socket.on('gameLocked', (game_id) => {
        console.log('Manually Locked:', game_id);
        io.emit('newGameLocked',game_id);
    });


    socket.on('answerRelease', (game_id) => {
        console.log(game_id);
        io.emit('newAnswerRelease',game_id);
    });
    socket.on('timeEdit', (game_id) => {
        io.emit('newTimeEdit',game_id);
    });
    
    socket.on('chatMessage', function(sender_id) {

        io.emit('newChatMessage', { sender_id });
    });

    socket.on('homeRefresh', function(sender_id) {

        console.log("home refresh");
        io.emit('newHomeRefresh', { sender_id });
    });

    socket.on('upcomingRefresh', function(sender_id) {

        console.log("upcoming refresh");
        io.emit('newUpcomingRefresh', { sender_id });
    });

    socket.on('myStreekRefresh', function(sender_id) {

        console.log("my streek refresh");
        io.emit('newMyStreekRefresh', { sender_id });
    });
    socket.on('gameDelete', function(sender_id) {

        console.log("game delete");
        io.emit('newgameDelete', { sender_id });
    });

    // let timerID = setInterval(async() => {
    //     console.log("------------1 seccccc");
    //     var fetch = new FetchStream("http://localhost/streekey/crone/change-game-status-to-start");
    //     fetch.on("data", function(chunk){
    //     console.log("-----------",JSON.stringify(chunk));
    //     });
    //     // console.log(json);
    // }, 10000);

    let timerID = setInterval(async() => {
        axios.get('https://streekey.com/crone/change-game-status-to-start')
        .then(res => {
               const headerDate = res.headers && res.headers.date ? res.headers.date : 'no response date';
               console.log('Status Code:', res.status);
               console.log('Game Released:', headerDate);
               console.log('connection:', socket.id);

               if(res.data !== null || res.data !== '') {
               const users = res.data;
               console.log(users);

                   for(user of users) {
                       io.emit("newReleaseGame1", user);
                   }

               }
       })
        .catch(err => {
           console.log('Error: ', err.message);
       });

        
    }, 60000);
    
});


server.listen(8443, function() {
    console.log('listening on *:8443');
});
