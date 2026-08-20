<div class="w3-container w3-main w3-responsive" style="margin-left:200px;">
    
    <div class="w3-row-padding w3-margin-top">
        
        <div class="w3-col m8 s12 w3-margin-bottom">
            <div class="w3-card w3-white w3-round-xlarge w3-padding-16 w3-border-top w3-border-blue" style="border-width: 4px !important;">
                <div class="w3-row-padding">
                    <div class="w3-quarter">
                         <a class="w3-button w3-green w3-round-large w3-block" style="margin-top: 22px" href="ptRegister.php">
                            <i class="fa fa-plus"></i> New
                        </a>
                    </div>
                    <div class="w3-threequarter">
                        <div class="w3-row-padding">
                            <div class="w3-half">
                                <label class="w3-small w3-text-blue"><b>From Date</b></label>
                                <input type="date" id="fromDate" class="w3-input w3-border-bottom w3-hover-light-grey" onchange="loadDateRange()">
                            </div>
                            <div class="w3-half">
                                <label class="w3-small w3-text-blue"><b>To Date</b></label>
                                <input type="date" id="toDate" class="w3-input w3-border-bottom w3-hover-light-grey" onchange="loadDateRange()">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w3-col m4 s12 w3-margin-bottom">
            <div class="w3-card w3-white w3-round-xlarge w3-padding-16 w3-border-top w3-border-amber" style="border-width: 4px !important;">
                <label class="w3-small w3-text-amber"><b>Quick Month View</b></label>
                <input type="month" id="monthFilter" class="w3-input w3-border-bottom w3-hover-light-grey" style="margin-top: 4px" onchange="loadMonthly()">
            </div>
        </div>

    </div>

    <div class="w3-row-padding w3-center">
        <div class="w3-third w3-margin-bottom">
            <div class="w3-card-2 w3-round-xlarge w3-light-grey w3-padding-16">
                <b class="w3-text-grey w3-small">Total Procedures</b><br>
                <span class="w3-xxlarge w3-text-indigo" id="totalProcedures">0</span>
            </div>
        </div>

        <div class="w3-third w3-margin-bottom">
            <div class="w3-card-2 w3-round-xlarge w3-light-grey w3-padding-16">
                <b class="w3-text-grey w3-small">Total Income</b><br>
                <span class="w3-xxlarge w3-text-teal" id="totalAmount">₹ 0</span>
            </div>
        </div>

        <div class="w3-third w3-margin-bottom">
            <div class="w3-padding-16">
                <button onclick="exportTableToCSV('procedures_summary.csv')" 
                        class="w3-button w3-indigo w3-round-large w3-small w3-margin-right">
                  <i class="fa fa-download"></i> CSV
                </button> 
                <button onclick="exportToPDF()" 
                        class="w3-button w3-deep-orange w3-round-large w3-small">
                  <i class="fa fa-file-pdf-o"></i> PDF
                </button>
            </div>
        </div>
    </div>
</div>