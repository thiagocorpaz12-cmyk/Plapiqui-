// G-code parsing worker: fetches the file and posts point batches to main thread
self.addEventListener('message', function(e){
    var data = e.data || {};
    if(data.cmd === 'parse' && data.url){
        parseUrl(data.url, data.maxPoints || 10000);
    }
});

function parseUrl(url, maxPoints){
    fetch(url).then(function(res){
        if(!res.ok) throw new Error('HTTP '+res.status);
        var reader = res.body.getReader();
        var decoder = new TextDecoder('utf-8');
        var buffer = ''; // hold partial line
        var pts = [];
        var totalLines = 0;
        var posted = 0;
        var batchSize = 500;

        function decimate(){
            // simple decimation to reduce pts size
            var out = [];
            for(var i=0;i<pts.length;i+=2) out.push(pts[i]);
            pts = out;
        }

        return reader.read().then(function processChunk(result){
            if(result.done){
                // flush last buffer
                if(buffer.length){
                    handleLine(buffer, pts);
                    totalLines++;
                }
                // post remaining pts
                if(pts.length) self.postMessage({type:'points', points: pts});
                self.postMessage({type:'done'});
                return;
            }
            var chunk = decoder.decode(result.value, {stream: true});
            buffer += chunk;
            var lines = buffer.split(/\r?\n/);
            buffer = lines.pop(); // last partial
            for(var i=0;i<lines.length;i++){
                var line = lines[i];
                totalLines++;
                handleLine(line, pts);
                if(pts.length >= batchSize){
                    self.postMessage({type:'points', points: pts});
                    posted += pts.length;
                    pts = [];
                    // if we've already posted many, decimate earlier posted points is not possible here
                }
                // if pts grows too big in memory, decimate
                if(pts.length > maxPoints*2){
                    decimate();
                }
            }
            return reader.read().then(processChunk);
        });

    }).catch(function(err){
        self.postMessage({type:'error', message: err && err.message ? err.message : String(err)});
    });
}

function handleLine(line, pts){
    // look for G0/G1 with X and/or Y
    var m = line.match(/^[GM]\d+\s+(.*)/i);
    if(!m) return;
    var parts = m[1].split(/\s+/);
    var nx = null, ny = null;
    for(var j=0;j<parts.length;j++){
        var p = parts[j];
        var mm = p.match(/^X([\-\d\.]+)/i);
        if(mm) nx = parseFloat(mm[1]);
        var mm2 = p.match(/^Y([\-\d\.]+)/i);
        if(mm2) ny = parseFloat(mm2[1]);
    }
    // maintain last position if coordinate omitted
    if(pts._last === undefined) pts._last = [0,0];
    var last = pts._last;
    if(nx !== null) last[0] = nx;
    if(ny !== null) last[1] = ny;
    pts.push([last[0], last[1]]);
}
