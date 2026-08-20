<?php
    if( (!isset($_SESSION)) ) // if the session is no  set then start to new session
    {
         session_start();
    }
    if(($_SESSION["uname"]!="")){
    
?>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href= "https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"> 
     <style>
    .card {
      width: 160px;
      padding: 20px;
      margin: 10px;
      border-radius: 12px;
      color: white;
      text-align: center;
      font-weight: bold;
      display: inline-block;
    }
    .procedure { background: #3f51b5; }   /* Blue */
    .revenue   { background: #4caf50; }   /* Green */
    .expense   { background: #f44336; }   /* Red */
  </style>
<script>
function showProperty(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","getFile.php?fileNumber="+str+"&key=file",true);
  xmlhttp.send();
}

function showBank(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","getFile.php?bank="+str+"&key=bank",true);
  xmlhttp.send();
}

function showBankNew(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
      
    if (this.readyState==4 && this.status==200) {
                document.getElementById('txtHint').innerHTML="";
                
                var data = this.responseText;
                var jsonResponse = JSON.parse(data);
                //console.log("response l:",jsonResponse.length);
                
                var filterSelect=document.createElement("select");
                filterSelect.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                filterSelect.id='staffFilterSelect';
              //  console.log("jsonresponse:",jsonResponse);
                 let unArray=[],branchArray=[];
                 
                 for (let rr = 0; rr < jsonResponse.length; rr++) { // changed this
                    let rowstaff = jsonResponse[rr]; // changed this
                    unArray[rr]=rowstaff["field_engineer"];
                    branchArray[rr]=rowstaff["branch"];
                 }   
                 uniqStaffArray = [...new Set(["all field engineers", ...unArray])];
                 uniqBranchArray = [...new Set(["all branches", ...branchArray])];
                 console.log("unique staff array:",uniqStaffArray,uniqBranchArray);
                for (let ur = 0; ur < uniqStaffArray.length; ur++) { // changed this
                    //let rowstaff = jsonResponse[rr]; // changed this
                    filterSelect.setAttribute("option", uniqStaffArray[ur]);
                    var opt = document.createElement('option');
                    opt.value = uniqStaffArray[ur];
                    opt.innerHTML = uniqStaffArray[ur];
                    filterSelect.appendChild(opt);
                }  
                
                var filterSelectBranch=document.createElement("select");
                filterSelectBranch.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                filterSelectBranch.id='branchFilterSelect';
                for (let ubr = 0; ubr < uniqBranchArray.length; ubr++) { // changed this
                    //let rowstaff = jsonResponse[rr]; // changed this
                    filterSelectBranch.setAttribute("option", uniqBranchArray[ubr]);
                    var opt = document.createElement('option');
                    opt.value = uniqBranchArray[ubr];
                    opt.innerHTML = uniqBranchArray[ubr];
                    filterSelectBranch.appendChild(opt);
                }  
                
                var headerdiv = document.createElement('div');
                headerdiv.setAttribute("class", "w3-responsive w3-center w3-orange");
                var h6=document.createElement("h5");
                h6.appendChild(document.createTextNode(str));
                headerdiv.appendChild(h6);
                var filterdiv = document.createElement('div');
                
                
                var filterFrom=document.createElement("INPUT");
                filterFrom.setAttribute("type", "date");
                filterFrom.id='filterFrom';
                filterFrom.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                
                var filterTo=document.createElement("INPUT");
                filterTo.setAttribute("type", "date");
                filterTo.id='filterTo';
                filterTo.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                
                filterdiv.appendChild(filterSelectBranch);
                filterdiv.appendChild(filterSelect);
                filterdiv.appendChild(filterFrom);
                filterdiv.appendChild(filterTo);
                
                filterTo.addEventListener("change", function() {
                    let filteredTodate=document.getElementById('filterTo').value;
                    let filteredFromdate=document.getElementById('filterFrom').value;
                    let filteredStaffSelect=document.getElementById('staffFilterSelect').value;
                    let filteredSelectBranch=document.getElementById('branchFilterSelect').value;
                    document.getElementById('txtHint').innerHTML="";
                    
                    var table = document.createElement('table');
                    table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                    var properties = ['fileNumber', 'property_type','inward_date','creditor_name','village','file_status','field_engineer']; // changed this

                    var tr = document.createElement('tr');
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode("S.No"));
                    tr.appendChild(th);
                    for (var i = 0; i < properties.length; i++) {
                        var th = document.createElement('th');
                        th.appendChild(document.createTextNode(properties[i]));
                        tr.appendChild(th);
                    }

                    table.appendChild(tr);
                    //alert(jsonResponse.length);
                    var tr, row;
                    let fdate=new Date(filteredFromdate);
                    fdate.setDate(fdate.getDate() - 1)
                    let tdate=new Date(filteredTodate);
                    let count=0;
                    for (let r = 0; r < jsonResponse.length; r++) { // changed this
                            tr = document.createElement('tr');
                            
                            row = jsonResponse[r]; // changed this
                          
                            let JsonDate=moment(row["inward_date"],"DD/MM/YYYY");   
                            let JsonStaff=row["field_engineer"];
                            let newJsonDate=new Date(JsonDate);
                            let JsonBranch=row["branch"];
                             console.log("json staff-filt staff:",JsonStaff,filteredStaffSelect);   
                             console.log("json branch-filt branch:",JsonBranch,filteredSelectBranch);   
                        let condition=false;     
                        if(filteredStaffSelect=="all field engineers" || filteredSelectBranch=="all branches"){
                            if(filteredStaffSelect=="all field engineers" & filteredSelectBranch=="all branches"){
                                condition=(newJsonDate >= fdate & newJsonDate <= tdate);
                            }else if(filteredSelectBranch=="all branches"){
                                condition=(filteredStaffSelect==JsonStaff & newJsonDate >= fdate & newJsonDate <= tdate);
                            }else if(filteredStaffSelect=="all field engineers"){
                                condition=(filteredSelectBranch==JsonBranch & newJsonDate >= fdate & newJsonDate <= tdate);
                            }
                        }else{
                            condition=(newJsonDate >= fdate & newJsonDate <= tdate);
                        }    
                            if(condition){
                           // if(filteredSelectBranch==JsonBranch & filteredStaffSelect==JsonStaff & newJsonDate >= fdate & newJsonDate <= tdate ){
                                console.log("status:","matched"); 
                                var td = document.createElement('td');
                                td.appendChild(document.createTextNode(++count));
                                tr.appendChild(td); 
                                for (var i = 0; i < properties.length; i++) {
                                    var td = document.createElement('td');
                                    if(properties[i]=="fileNumber"){
                                        var a = document.createElement('a'); 
                                        var link = document.createTextNode(row["fileNumber"]);
                                        a.appendChild(link); 
                                        a.title = row["fileNumber"]; 
                                        if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC" || row["creditor_name"]=="TS-CAB"){
                                            if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                                a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }else{
                                                a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Karnataka Bank"){
                                             a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        if(row["creditor_name"]=="LIC"){
                                            if(row['scheme']=="PVR1"){
                                                a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR2"){
                                                a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR3"){
                                                a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR5"){
                                                a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR6"){
                                                a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Can-fin"){
                                            a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        a.target = "_blank"; 
                                        td.setAttribute("class", "w3-text-blue");
                                        td.appendChild(a);
                                    }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                         td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                                    }else{
                                         td.appendChild(document.createTextNode(row[properties[i]]));
                                    }
                                    tr.appendChild(td);
                                } 
                            }
                       // }    
                        table.appendChild(tr);
                    }  
                    var h6=document.createElement("p");
                    h6.appendChild(document.createTextNode(filteredStaffSelect+"     "+moment(filteredFromdate).format('DD/MM/YYYY')+" - "+moment(filteredTodate).format('DD/MM/YYYY')));
                    headerdiv.appendChild(h6);
                    document.getElementById('txtHint').appendChild(headerdiv);
                    document.getElementById('txtHint').appendChild(table);    

                });    
                
                var table = document.createElement('table');
               
                table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                var properties = ['fileNumber', 'property_type', 'inward_date','creditor_name','village','file_status','field_engineer']; // changed this

                var tr = document.createElement('tr');
                var th = document.createElement('th');
                th.appendChild(document.createTextNode("S.No"));
                tr.appendChild(th);
                for (var i = 0; i < properties.length; i++) {
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode(properties[i]));
                    tr.appendChild(th);
                }
                table.appendChild(tr);
                
                var tr, row;
                let count=0;
                console.log("jsonResponse:", jsonResponse); // changed this
                for (let r = 0; r < jsonResponse.length; r++) { // changed this
                        tr = document.createElement('tr');
                        var td = document.createElement('td');
                        td.appendChild(document.createTextNode(++count));
                        tr.appendChild(td);
                        row = jsonResponse[r]; // changed this
                        for (var i = 0; i < properties.length; i++) {
                            var td = document.createElement('td');
                            if(properties[i]=="fileNumber"){
                                var a = document.createElement('a'); 
                                var link = document.createTextNode(row["fileNumber"]);
                                a.appendChild(link); 
                                a.title = row["fileNumber"]; 
                                if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC" || row["creditor_name"]=="TS-CAB"){
                                    if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                        a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }else{
                                        a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Karnataka Bank"){
                                     a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                }
                                if(row["creditor_name"]=="LIC"){
                                    if(row['scheme']=="PVR1"){
                                        a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR2"){
                                        a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR3"){
                                        a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR5"){
                                        a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR6"){
                                        a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Can-fin"){
                                    a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                }
                                a.target = "_blank"; 
                                td.setAttribute("class", "w3-text-blue");
                                td.appendChild(a);
                            }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                 td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                            }else{
                                 td.appendChild(document.createTextNode(row[properties[i]]));
                            }
                            tr.appendChild(td);
                        }
                        table.appendChild(tr);
                    }  
               
                document.getElementById('txtHint').appendChild(headerdiv);
               
                document.getElementById('txtHint').appendChild(filterdiv);
                document.getElementById('txtHint').appendChild(table);
    }
    }
  xmlhttp.open("GET","getFileJson.php?bank="+str+"&key=bank",true);
  xmlhttp.send();
}

function showStaff(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","getFile.php?staff="+str+"&key=staff",true);
  xmlhttp.send();
}

function showStaffNew(str,staffType) {
    if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
      
    if (this.readyState==4 && this.status==200) {
                document.getElementById('txtHint').innerHTML="";
                
                var data = this.responseText;
                var jsonResponse = JSON.parse(data);
                var headerdiv = document.createElement('div');
                headerdiv.setAttribute("class", "w3-responsive w3-center w3-orange");
                var h6=document.createElement("h5");
                h6.appendChild(document.createTextNode(str));
                headerdiv.appendChild(h6);
                var filterdiv = document.createElement('div');
                var filterFrom=document.createElement("INPUT");
                filterFrom.setAttribute("type", "date");
                filterFrom.id='filterFrom';
                filterFrom.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                var filterTo=document.createElement("INPUT");
                filterTo.setAttribute("type", "date");
                filterTo.id='filterTo';
                filterTo.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                
                filterdiv.appendChild(filterFrom);
                filterdiv.appendChild(filterTo);
                
                filterTo.addEventListener("change", function() {
                    let filteredTodate=document.getElementById('filterTo').value;
                    let filteredFromdate=document.getElementById('filterFrom').value;
                    document.getElementById('txtHint').innerHTML="";
                    
                    var table = document.createElement('table');
                    table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                    var properties = ['fileNumber', 'property_type','inward_date','creditor_name','village']; // changed this

                    var tr = document.createElement('tr');
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode("S.No"));
                    tr.appendChild(th);
                    for (var i = 0; i < properties.length; i++) {
                        var th = document.createElement('th');
                        th.appendChild(document.createTextNode(properties[i]));
                        tr.appendChild(th);
                    }

                    table.appendChild(tr);
                    //alert(jsonResponse.length);
                    var tr, row;
                    let fdate=new Date(filteredFromdate);
                    fdate.setDate(fdate.getDate() - 1)
                    let tdate=new Date(filteredTodate);
                    let count=0;
                    for (let r = 0; r < jsonResponse.length; r++) { // changed this
                            tr = document.createElement('tr');
                            
                            row = jsonResponse[r]; // changed this
                          
                            let JsonDate=moment(row["inward_date"],"DD/MM/YYYY");    
                            let newJsonDate=new Date(JsonDate);
                             console.log("json date:",newJsonDate);   
                           console.log("from date:",fdate);   
                           console.log("to date:",tdate);   
                           
                          if(newJsonDate >= fdate & newJsonDate <= tdate){
                                console.log("status:","matched"); 
                                var td = document.createElement('td');
                                td.appendChild(document.createTextNode(++count));
                                tr.appendChild(td); 
                                for (var i = 0; i < properties.length; i++) {
                                    var td = document.createElement('td');
                                    if(properties[i]=="fileNumber"){
                                        var a = document.createElement('a'); 
                                        var link = document.createTextNode(row["fileNumber"]);
                                        a.appendChild(link); 
                                        a.title = row["fileNumber"]; 
                                        if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC"){
                                            if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                                a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }else{
                                                a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Karnataka Bank"){
                                             a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        if(row["creditor_name"]=="LIC"){
                                            if(row['scheme']=="PVR1"){
                                                a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR2"){
                                                a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR3"){
                                                a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR5"){
                                                a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR6"){
                                                a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Can-fin"){
                                            a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        a.target = "_blank"; 
                                        td.setAttribute("class", "w3-text-blue");
                                        td.appendChild(a);
                                    }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                         td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                                    }else{
                                         td.appendChild(document.createTextNode(row[properties[i]]));
                                    }
                                    tr.appendChild(td);
                                } 
                            }   
                            table.appendChild(tr);
                    }  
                    var h6=document.createElement("p");
                    h6.appendChild(document.createTextNode("     "+moment(filteredFromdate).format('DD/MM/YYYY')+" - "+moment(filteredTodate).format('DD/MM/YYYY')));
                    headerdiv.appendChild(h6);
                    document.getElementById('txtHint').appendChild(headerdiv);
                    document.getElementById('txtHint').appendChild(table);    

                });    
                
                var table = document.createElement('table');
               
                table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                var properties = ['fileNumber', 'property_type', 'inward_date','creditor_name','village']; // changed this

                var tr = document.createElement('tr');
                var th = document.createElement('th');
                th.appendChild(document.createTextNode("S.No"));
                tr.appendChild(th);
                for (var i = 0; i < properties.length; i++) {
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode(properties[i]));
                    tr.appendChild(th);
                }
                table.appendChild(tr);
                
                var tr, row;
                let count=0;
                console.log("jsonResponse:", jsonResponse); // changed this
                for (let r = 0; r < jsonResponse.length; r++) { // changed this
                        tr = document.createElement('tr');
                        var td = document.createElement('td');
                        td.appendChild(document.createTextNode(++count));
                        tr.appendChild(td);
                        row = jsonResponse[r]; // changed this
                        for (var i = 0; i < properties.length; i++) {
                            var td = document.createElement('td');
                            if(properties[i]=="fileNumber"){
                                var a = document.createElement('a'); 
                                var link = document.createTextNode(row["fileNumber"]);
                                a.appendChild(link); 
                                a.title = row["fileNumber"]; 
                                if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC"){
                                    if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                        a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }else{
                                        a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Karnataka Bank"){
                                     a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                }
                                if(row["creditor_name"]=="LIC"){
                                    if(row['scheme']=="PVR1"){
                                        a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR2"){
                                        a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR3"){
                                        a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR5"){
                                        a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR6"){
                                        a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Can-fin"){
                                    a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                }
                                a.target = "_blank"; 
                                td.setAttribute("class", "w3-text-blue");
                                td.appendChild(a);
                            }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                 td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                            }else{
                                 td.appendChild(document.createTextNode(row[properties[i]]));
                            }
                            tr.appendChild(td);
                        }
                        table.appendChild(tr);
                    }  
               
                document.getElementById('txtHint').appendChild(headerdiv);
               
                document.getElementById('txtHint').appendChild(filterdiv);
                document.getElementById('txtHint').appendChild(table);
    }
    }
  xmlhttp.open("GET","getFileJson.php?staffName="+str+"&key=staff&staffType="+staffType,true);
  xmlhttp.send();
}

function showFilesWithStatus(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
      
    if (this.readyState==4 && this.status==200) {
                document.getElementById('txtHint').innerHTML="";
                
                var data = this.responseText;
                var jsonResponse = JSON.parse(data);
                var headerdiv = document.createElement('div');
                headerdiv.setAttribute("class", "w3-responsive w3-center w3-orange");
                var h6=document.createElement("h5");
                h6.appendChild(document.createTextNode(str));
                headerdiv.appendChild(h6);
                var filterdiv = document.createElement('div');
                var filterFrom=document.createElement("INPUT");
                filterFrom.setAttribute("type", "date");
                filterFrom.id='filterFrom';
                filterFrom.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                var filterTo=document.createElement("INPUT");
                filterTo.setAttribute("type", "date");
                filterTo.id='filterTo';
                filterTo.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                
                filterdiv.appendChild(filterFrom);
                filterdiv.appendChild(filterTo);
                
                filterTo.addEventListener("change", function() {
                    let filteredTodate=document.getElementById('filterTo').value;
                    let filteredFromdate=document.getElementById('filterFrom').value;
                    document.getElementById('txtHint').innerHTML="";
                    
                    var table = document.createElement('table');
                    table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                    var properties = ['fileNumber', 'property_type','inward_date','creditor_name','village','remarks']; // changed this

                    var tr = document.createElement('tr');
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode("S.No"));
                    tr.appendChild(th);
                    for (var i = 0; i < properties.length; i++) {
                        var th = document.createElement('th');
                        th.appendChild(document.createTextNode(properties[i]));
                        tr.appendChild(th);
                    }

                    table.appendChild(tr);
                    //alert(jsonResponse.length);
                    var tr, row;
                    let fdate=new Date(filteredFromdate);
                    fdate.setDate(fdate.getDate() - 1)
                    let tdate=new Date(filteredTodate);
                    let count=0;
                    for (let r = 0; r < jsonResponse.length; r++) { // changed this
                            tr = document.createElement('tr');
                            
                            row = jsonResponse[r]; // changed this
                          
                            let JsonDate=moment(row["inward_date"],"DD/MM/YYYY");    
                            let newJsonDate=new Date(JsonDate);
                             console.log("json date:",newJsonDate);   
                           console.log("from date:",fdate);   
                           console.log("to date:",tdate);   
                           
                          if(newJsonDate >= fdate & newJsonDate <= tdate){
                                console.log("status:","matched"); 
                                var td = document.createElement('td');
                                td.appendChild(document.createTextNode(++count));
                                tr.appendChild(td); 
                                for (var i = 0; i < properties.length; i++) {
                                    var td = document.createElement('td');
                                    if(properties[i]=="fileNumber"){
                                        var a = document.createElement('a'); 
                                        var link = document.createTextNode(row["fileNumber"]);
                                        a.appendChild(link); 
                                        a.title = row["fileNumber"]; 
                                        if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC"){
                                            if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                                a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }else{
                                                a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Karnataka Bank"){
                                             a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        if(row["creditor_name"]=="LIC"){
                                            if(row['scheme']=="PVR1"){
                                                a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR2"){
                                                a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR3"){
                                                a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR5"){
                                                a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR6"){
                                                a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Can-fin"){
                                            a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        a.target = "_blank"; 
                                        td.setAttribute("class", "w3-text-blue");
                                        td.appendChild(a);
                                    }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                         td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                                    }else{
                                         td.appendChild(document.createTextNode(row[properties[i]]));
                                    }
                                    tr.appendChild(td);
                                } 
                            }   
                            table.appendChild(tr);
                    }  
                    var h6=document.createElement("p");
                    h6.appendChild(document.createTextNode("     "+moment(filteredFromdate).format('DD/MM/YYYY')+" - "+moment(filteredTodate).format('DD/MM/YYYY')));
                    headerdiv.appendChild(h6);
                    document.getElementById('txtHint').appendChild(headerdiv);
                    document.getElementById('txtHint').appendChild(table);    

                });    
                
                var table = document.createElement('table');
               
                table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                var properties = ['fileNumber', 'property_type', 'inward_date','creditor_name','village','remarks']; // changed this

                var tr = document.createElement('tr');
                var th = document.createElement('th');
                th.appendChild(document.createTextNode("S.No"));
                tr.appendChild(th);
                for (var i = 0; i < properties.length; i++) {
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode(properties[i]));
                    tr.appendChild(th);
                }
                table.appendChild(tr);
                
                var tr, row;
                let count=0;
                console.log("jsonResponse:", jsonResponse); // changed this
                for (let r = 0; r < jsonResponse.length; r++) { // changed this
                        tr = document.createElement('tr');
                        var td = document.createElement('td');
                        td.appendChild(document.createTextNode(++count));
                        tr.appendChild(td);
                        row = jsonResponse[r]; // changed this
                        for (var i = 0; i < properties.length; i++) {
                            var td = document.createElement('td');
                            if(properties[i]=="fileNumber"){
                                var a = document.createElement('a'); 
                                var link = document.createTextNode(row["fileNumber"]);
                                a.appendChild(link); 
                                a.title = row["fileNumber"]; 
                                if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC"){
                                    if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                        a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }else{
                                        a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Karnataka Bank"){
                                     a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                }
                                if(row["creditor_name"]=="LIC"){
                                    if(row['scheme']=="PVR1"){
                                        a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR2"){
                                        a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR3"){
                                        a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR5"){
                                        a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR6"){
                                        a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Can-fin"){
                                    a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                }
                                a.target = "_blank"; 
                                td.setAttribute("class", "w3-text-blue");
                                td.appendChild(a);
                            }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                 td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                            }else{
                                 td.appendChild(document.createTextNode(row[properties[i]]));
                            }
                            tr.appendChild(td);
                        }
                        table.appendChild(tr);
                    }  
               
                document.getElementById('txtHint').appendChild(headerdiv);
               
                document.getElementById('txtHint').appendChild(filterdiv);
                document.getElementById('txtHint').appendChild(table);
    }
    }
  xmlhttp.open("GET","getFileWithStatus.php?status="+str,true);
  xmlhttp.send();
}

function showFilteredByDate(){ 
    alert("hi");
}

  var request=new XMLHttpRequest();  
  function fileSearchInfo(){  
    var name=document.dashboard.fileSearch.value;  
    var url="getFile.php?fileNumber="+name+"&key=afileSearch";  

    try{  
      request.onreadystatechange=function(){  
          if(request.readyState==4){  
              var val=request.responseText;  
              document.getElementById('txtHint').innerHTML=val;  
          }  
      }//end of function  
      request.open("GET",url,true);  
      request.send();  
    }catch(e){alert("Unable to connect to server");}  
  }  


  function villageSearchInfo(){  
    var name=document.dashboard.villageSearch.value;  
    var url="getFile.php?village="+name+"&key=villageSearch";  

    try{  
      request.onreadystatechange=function(){  
          if(request.readyState==4){  
              var val=request.responseText;  
              document.getElementById('txtHint').innerHTML=val;  
          }  
      }//end of function  
      request.open("GET",url,true);  
      request.send();  
    }catch(e){alert("Unable to connect to server");}  
  }  
  
  function villageSearchInfoNew(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  //alert(str);
  xmlhttp.onreadystatechange=function() {
      
    if (this.readyState==4 && this.status==200) {
                document.getElementById('txtHint').innerHTML="";
                
                var data = this.responseText;
                var jsonResponse = JSON.parse(data);
                //console.log("response l:",jsonResponse.length);
                
                var filterSelect=document.createElement("select");
                filterSelect.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                filterSelect.id='creditorFilterSelect';
              //  console.log("jsonresponse:",jsonResponse);
                 let unArray=[];
                 for (let rr = 0; rr < jsonResponse.length; rr++) { // changed this
                    let rowstaff = jsonResponse[rr]; // changed this
                    unArray[rr]=rowstaff["creditor_name"]+"-"+rowstaff["branch"];
                 }   
                 uniqBankArray = [...new Set(unArray)];
                 
                 console.log("unique staff array:",uniqBankArray);
                for (let ur = 0; ur < uniqBankArray.length; ur++) { // changed this
                    //let rowstaff = jsonResponse[rr]; // changed this
                    filterSelect.setAttribute("option", uniqBankArray[ur]);
                    var opt = document.createElement('option');
                    opt.value = uniqBankArray[ur];
                    opt.innerHTML = uniqBankArray[ur];
                    filterSelect.appendChild(opt);
                }  
              
                var headerdiv = document.createElement('div');
                headerdiv.setAttribute("class", "w3-responsive w3-center w3-orange");
                var h6=document.createElement("h5");
                h6.appendChild(document.createTextNode(str));
                headerdiv.appendChild(h6);
                var filterdiv = document.createElement('div');
                
                
                var filterFrom=document.createElement("INPUT");
                filterFrom.setAttribute("type", "date");
                filterFrom.id='filterFrom';
                filterFrom.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                var filterTo=document.createElement("INPUT");
                filterTo.setAttribute("type", "date");
                filterTo.id='filterTo';
                filterTo.setAttribute("class", "w3-input w3-half w3-border w3-round-xlarge");
                
                filterdiv.appendChild(filterSelect);
                filterdiv.appendChild(filterFrom);
                filterdiv.appendChild(filterTo);
                
                filterTo.addEventListener("change", function() {
                    let filteredTodate=document.getElementById('filterTo').value;
                    let filteredFromdate=document.getElementById('filterFrom').value;
                    let filteredCreditorSelect=document.getElementById('creditorFilterSelect').value;
                    document.getElementById('txtHint').innerHTML="";
                    
                    var table = document.createElement('table');
                    table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                    var properties = ['fileNumber', 'property_type','inward_date','creditor_name','village','file_status','field_engineer']; // changed this

                    var tr = document.createElement('tr');
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode("S.No"));
                    tr.appendChild(th);
                    for (var i = 0; i < properties.length; i++) {
                        var th = document.createElement('th');
                        th.appendChild(document.createTextNode(properties[i]));
                        tr.appendChild(th);
                    }

                    table.appendChild(tr);
                    //alert(jsonResponse.length);
                    var tr, row;
                    let fdate=new Date(filteredFromdate);
                    fdate.setDate(fdate.getDate() - 1)
                    let tdate=new Date(filteredTodate);
                    let count=0;
                    for (let r = 0; r < jsonResponse.length; r++) { // changed this
                            tr = document.createElement('tr');
                            
                            row = jsonResponse[r]; // changed this
                          
                            let JsonDate=moment(row["inward_date"],"DD/MM/YYYY");   
                            let JsonStaff=row["creditor_name"]+"-"+row["branch"];
                            let newJsonDate=new Date(JsonDate);
//                             console.log("json date:",newJsonDate);   
//                           console.log("from date:",fdate);   
//                           console.log("to date:",tdate);   
//                           
                          if(filteredCreditorSelect==JsonStaff & newJsonDate >= fdate & newJsonDate <= tdate ){
                                console.log("status:","matched"); 
                                var td = document.createElement('td');
                                td.appendChild(document.createTextNode(++count));
                                tr.appendChild(td); 
                                for (var i = 0; i < properties.length; i++) {
                                    var td = document.createElement('td');
                                    if(properties[i]=="fileNumber"){
                                        var a = document.createElement('a'); 
                                        var link = document.createTextNode(row["fileNumber"]);
                                        a.appendChild(link); 
                                        a.title = row["fileNumber"]; 
                                        if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC"){
                                            if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                                a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }else{
                                                a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Karnataka Bank"){
                                             a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        if(row["creditor_name"]=="LIC"){
                                            if(row['scheme']=="PVR1"){
                                                a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR2"){
                                                a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR3"){
                                                a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR5"){
                                                a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                            }else if(row['scheme']=="PVR6"){
                                                a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                            }
                                        }
                                        if(row["creditor_name"]=="Can-fin"){
                                            a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                        }
                                        a.target = "_blank"; 
                                        td.setAttribute("class", "w3-text-blue");
                                        td.appendChild(a);
                                    }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                         td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                                    }else{
                                         td.appendChild(document.createTextNode(row[properties[i]]));
                                    }
                                    tr.appendChild(td);
                                } 
                            }   
                            table.appendChild(tr);
                    }  
                    var h6=document.createElement("p");
                    h6.appendChild(document.createTextNode(filteredCreditorSelect+"     "+moment(filteredFromdate).format('DD/MM/YYYY')+" - "+moment(filteredTodate).format('DD/MM/YYYY')));
                    headerdiv.appendChild(h6);
                    document.getElementById('txtHint').appendChild(headerdiv);
                    document.getElementById('txtHint').appendChild(table);    

                });    
                
                var table = document.createElement('table');
               
                table.setAttribute('class', 'w3-responsive w3-table-all w3-round');
                var properties = ['fileNumber', 'property_type', 'inward_date','creditor_name','village','file_status','field_engineer']; // changed this

                var tr = document.createElement('tr');
                var th = document.createElement('th');
                th.appendChild(document.createTextNode("S.No"));
                tr.appendChild(th);
                for (var i = 0; i < properties.length; i++) {
                    var th = document.createElement('th');
                    th.appendChild(document.createTextNode(properties[i]));
                    tr.appendChild(th);
                }
                table.appendChild(tr);
                
                var tr, row;
                let count=0;
                console.log("jsonResponse:", jsonResponse); // changed this
                for (let r = 0; r < jsonResponse.length; r++) { // changed this
                        tr = document.createElement('tr');
                        var td = document.createElement('td');
                        td.appendChild(document.createTextNode(++count));
                        tr.appendChild(td);
                        row = jsonResponse[r]; // changed this
                        for (var i = 0; i < properties.length; i++) {
                            var td = document.createElement('td');
                            if(properties[i]=="fileNumber"){
                                var a = document.createElement('a'); 
                                var link = document.createTextNode(row["fileNumber"]);
                                a.appendChild(link); 
                                a.title = row["fileNumber"]; 
                                if(row["creditor_name"]=="SBI" || row["creditor_name"]=="SBI RACPC"){
                                    if(row['property_type']=="New_Flat" || row['property_type']=="Old_Flat" || row['property_type']=="Semi_Finished_Flat" || row['property_type']=="Flat"){
                                        a.href = "SBI_Flat/sbi_flat_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }else{
                                        a.href = "SBI_L&B/viewProperty.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Karnataka Bank"){
                                     a.href = "KB/view_kb_property.php?fileNumber="+row["fileNumber"]; 
                                }
                                if(row["creditor_name"]=="LIC"){
                                    if(row['scheme']=="PVR1"){
                                        a.href = "LIC_PVR1/view_lic_pvr1_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR2"){
                                        a.href = "LIC_PVR2/view_lic_pvr2_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR3"){
                                        a.href = "LIC_PVR3/view_lic_pvr3_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR5"){
                                        a.href = "LIC_PVR5/view_lic_pvr5_property.php?fileNumber="+row["fileNumber"]; 
                                    }else if(row['scheme']=="PVR6"){
                                        a.href = "LIC_PVR6/view_lic_pvr6_property.php?fileNumber="+row["fileNumber"]; 
                                    }
                                }
                                if(row["creditor_name"]=="Can-fin"){
                                    a.href = "canfin/canfin_viewProperty.php?fileNumber="+row["fileNumber"]; 
                                }
                                a.target = "_blank"; 
                                td.setAttribute("class", "w3-text-blue");
                                td.appendChild(a);
                            }else if(properties[i]=="creditor_name" || properties[i]=="branch"){
                                 td.appendChild(document.createTextNode(row["creditor_name"]+"-"+row["branch"]));
                            }else{
                                 td.appendChild(document.createTextNode(row[properties[i]]));
                            }
                            tr.appendChild(td);
                        }
                        table.appendChild(tr);
                    }  
               
                document.getElementById('txtHint').appendChild(headerdiv);
               
                document.getElementById('txtHint').appendChild(filterdiv);
                document.getElementById('txtHint').appendChild(table);
    }
    }
  xmlhttp.open("GET","getFileJson.php?village="+str+"&key=villageSearch",true);
  xmlhttp.send();
}  
</script>

<?php require './sidebar.php'; ?>
<div class="w3-container w3-center w3-green"> <h4>Properties</h4></div>
<!--<div class="w3-container w3-center w3-gray"> <h4>VDC</h4></div>-->
      <br>
<div class="w3-container w3-main" style="margin-left:200px;">
    
    <div class="w3-center" style="margin-top:20px;">
    <div class="card procedure">
      <i class="fa fa-file-alt fa-2x"></i>
      <p>Procedure</p>
      <h3>₹</h3>
    </div>

    <div class="card revenue">
      <i class="fa fa-dollar-sign fa-2x"></i>
      <p>Revenue</p>
      <h3>₹</h3>
    </div>

    <div class="card expense">
      <i class="fa fa-wallet fa-2x"></i>
      <p>Expenditure</p>
      <h3>₹</h3>
    </div>
  </div>
  
   
</div>
       <br><br><br>
<div class="w3-mobile w3-main w3-container" style="margin-left:200px;">
      
    <div class="w3-row-padding">
          
    <form name="dashboard">
        
        
       <input class="w3-input w3-half w3-border w3-round-xlarge" type="text"  name="villageSearch" placeholder="Search by Clinic Name"  maxlength="100" onkeyup="villageSearchInfoNew(this.value)">
    

        <select class="w3-select w3-border w3-half w3-round-xlarge" name="bank" onchange="showBankNew(this.value)">  
             <option value=""  selected>Select Clinic</option>
         <?php include 'dbcon.php';?>
             <?php  
                        error_reporting(0);

                         $sql = "SELECT cluster_name from cluster";
                         $result = mysqli_query($conn, $sql);
                         // Store the entire result set in an array
                         $options = [];
                         while ($row = mysqli_fetch_assoc($result)) {
                             $options[] = $row["cluster_name"];
                         
                        

                 ?>
                
                     
                         <?php foreach ($options as $cname): ?>
                        <option value="<?php echo $cname; ?>"><?php echo $cname; ?></option>
                    <?php endforeach; ?>
                          <?php
                        }
                        mysqli_close($conn);
                     ?>

                 
                </select>
            </div>
        <select class="w3-select w3-border w3-half w3-round-xlarge" name="bank" onchange='showStaffNew(this.value,"fieldengineer")'>
                    <option value=""  selected>Select User</option>
                    <?php include 'dbcon.php';?>		
                    <?php  
                        error_reporting(0);
                        $sql3 = "SELECT login_mail_id from user";
                        $result3 = mysqli_query($conn, $sql3);
                        while($row3 = mysqli_fetch_assoc($result3)) {
                     ?>     
                            <option  value='<?php echo $row3["login_mail_id"];?>'><?php echo $row3["login_mail_id"] ;?></option>  						
                    <?php
                        }
                        mysqli_close($conn);
                     ?>
        </select>
        <select class="w3-select w3-border w3-half w3-round-xlarge" name="bank" onchange='showStaffNew(this.value,"ToWhomeItWasIssued")'>
                    <option value=""  selected>Select Incharge</option>
                    <?php include 'dbcon.php';?>		
                    <?php  
                        error_reporting(0);
                        $sql3 = "SELECT login_mail_id from user";
                        $result3 = mysqli_query($conn, $sql3);
                        while($row3 = mysqli_fetch_assoc($result3)) {
                     ?>     
                            <option  value='<?php echo $row3["login_mail_id"];?>'><?php echo $row3["login_mail_id"] ;?></option>  						
                    <?php
                        }
                        mysqli_close($conn);
                     ?>
        </select>
        <select class="w3-select w3-border w3-half w3-round-xlarge" name="bank" onchange='showStaffNew(this.value,"feedingPerson")'>
                    <option value=""  selected>Select Feeding Person</option>
                    <?php include 'dbcon.php';?>		
                    <?php  
                        error_reporting(0);
                        $sql3 = "SELECT login_mail_id from user";
                        $result3 = mysqli_query($conn, $sql3);
                        while($row3 = mysqli_fetch_assoc($result3)) {
                     ?>     
                            <option  value='<?php echo $row3["login_mail_id"];?>'><?php echo $row3["login_mail_id"] ;?></option>  						
                    <?php
                        }
                        mysqli_close($conn);
                     ?>
        </select>
         <input class="w3-input w3-half w3-border w3-round-xlarge" type="date"  name="fileSearch" placeholder="Search by Date"  maxlength="100" onkeyup="fileSearchInfo()">
                 <!--   <input type="text" name="users" class="w3-select w3-half w3-round" onchange="showUser(this.value)"/>
        <button value="click" class="w3-button w3-round-xlarge w3-green">Submit</button> -->
    </form>
    </div>    
</div>
<br>
  <div id="txtHint" class="w3-container w3-main" style="margin-left:200px;"><b>Info will be listed here.</b>
<!--      <input class="w3-input w3-half w3-border w3-round-xlarge" type="date"  name="from" placeholder="filterByDate"  maxlength="100" >
      <input class="w3-input w3-half w3-border w3-round-xlarge" type="date"  name="to" id="todate" placeholder="filterByDate"  maxlength="100">
      -->
    
  </div>


<br><br><br><br><br><br><br><br>

<?php require './footer.php'; ?>




     
</body>
</html> 
<?php
}else{
    echo header("Location:index");
}
?>




 
