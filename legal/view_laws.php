
<?php
$laws = [
  [
    "category" => "Minor Offences",
    "examples" => [
      ["offence" => "Littering", "details" => "Improper disposal of waste in public areas", "penalty" => "Fines or community service"],
      ["offence" => "Loitering", "details" => "Remaining in public places without purpose", "penalty" => "Fines or warnings"],
      ["offence" => "Petty Theft", "details" => "Stealing low-value items", "penalty" => "Fines or up to 6 months imprisonment"],
    ],
    "severity" => "Low"
  ],
  [
    "category" => "Public Order Offences",
    "examples" => [
      ["offence" => "Disorderly Conduct", "details" => "Causing disturbance in public", "penalty" => "Fines or up to 1 year imprisonment"],
      ["offence" => "Rioting", "details" => "Participating in violent public disturbance", "penalty" => "Up to 5 years imprisonment"],
      ["offence" => "Unlawful Assembly", "details" => "Gathering without legal permission", "penalty" => "Fines or up to 2 years imprisonment"],
    ],
    "severity" => "Medium"
  ],
  [
    "category" => "Acts Injurious to the Public",
    "examples" => [
      ["offence" => "Obscenity", "details" => "Publishing or displaying obscene material", "penalty" => "Fines or up to 2 years imprisonment"],
      ["offence" => "Dangerous Driving", "details" => "Driving recklessly endangering lives", "penalty" => "Fines or up to 5 years imprisonment"],
      ["offence" => "Environmental Harm", "details" => "Pollution or destruction of natural resources", "penalty" => "Fines or imprisonment depending on severity"],
    ],
    "severity" => "Medium"
  ],
  [
    "category" => "Property Offences",
    "examples" => [
      ["offence" => "Theft", "details" => "Taking property without consent", "penalty" => "1–7 years imprisonment"],
      ["offence" => "Fraud", "details" => "Deception for financial gain", "penalty" => "Up to 14 years imprisonment"],
      ["offence" => "Arson", "details" => "Deliberately setting fire to property", "penalty" => "Up to 10 years imprisonment"],
      ["offence" => "Burglary", "details" => "Breaking into property to commit crime", "penalty" => "Up to 14 years imprisonment"],
    ],
    "severity" => "Medium–High"
  ],
  [
    "category" => "Offences Against the Person (Violence)",
    "examples" => [
      ["offence" => "Common Assault", "details" => "Causing physical harm or threatening violence", "penalty" => "Up to 2–5 years imprisonment"],
      ["offence" => "Aggravated Assault", "details" => "Assault involving weapons or serious injury", "penalty" => "Up to 10 years imprisonment"],
      ["offence" => "Domestic Violence", "details" => "Violence within family or household", "penalty" => "Fines or imprisonment depending on severity"],
      ["offence" => "Sexual Violence", "details" => "Rape, sexual assault, indecent acts", "penalty" => "Up to life imprisonment"],
      ["offence" => "Kidnapping", "details" => "Unlawful confinement or abduction", "penalty" => "Up to 20 years imprisonment"],
      ["offence" => "Attempted Murder", "details" => "Intentionally trying to kill another person", "penalty" => "Long-term imprisonment"],
      ["offence" => "Murder", "details" => "Unlawful killing of another person", "penalty" => "Life imprisonment or capital punishment"],
    ],
    "severity" => "High–Extreme"
  ],
  [
    "category" => "Marriage, Family & Reputation",
    "examples" => [
      ["offence" => "Bigamy", "details" => "Marrying while already married", "penalty" => "Up to 7 years imprisonment"],
      ["offence" => "Child Neglect", "details" => "Failure to provide care for children", "penalty" => "Fines or imprisonment"],
      ["offence" => "Defamation", "details" => "Damaging another’s reputation", "penalty" => "Fines or damages awarded"],
    ],
    "severity" => "Medium–High"
  ],
  [
    "category" => "Justice & Administration",
    "examples" => [
      ["offence" => "Perjury", "details" => "Lying under oath in court", "penalty" => "Up to 7 years imprisonment"],
      ["offence" => "Bribery", "details" => "Offering or accepting unlawful advantage", "penalty" => "Up to 10 years imprisonment"],
      ["offence" => "Contempt of Court", "details" => "Disobeying or disrespecting court orders", "penalty" => "Fines or up to 2 years imprisonment"],
    ],
    "severity" => "Medium"
  ],
  [
    "category" => "Conspiracy & Accessories",
    "examples" => [
      ["offence" => "Conspiracy", "details" => "Agreement to commit unlawful act", "penalty" => "Equal to principal offence"],
      ["offence" => "Aiding Offenders", "details" => "Helping criminals evade justice", "penalty" => "Equal to principal offence"],
      ["offence" => "Attempted Crimes", "details" => "Trying but failing to commit crime", "penalty" => "Equal to principal offence"],
    ],
    "severity" => "Variable"
  ],
  [
    "category" => "Cybercrime",
    "examples" => [
      ["offence" => "Hacking", "details" => "Unauthorized access to computer systems", "penalty" => "Up to 7 years imprisonment"],
      ["offence" => "Phishing", "details" => "Fraudulent emails to steal data", "penalty" => "Fines + 3–5 years imprisonment"],
      ["offence" => "Identity Theft", "details" => "Using another person’s digital identity", "penalty" => "Up to 10 years imprisonment"],
      ["offence" => "Cyberbullying", "details" => "Harassment via digital platforms", "penalty" => "Fines or 1–3 years imprisonment"],
    ],
    "severity" => "High"
  ],
  [
    "category" => "High-Level Crimes",
    "examples" => [
      ["offence" => "Treason", "details" => "Betrayal of the state", "penalty" => "Life imprisonment or capital punishment"],
      ["offence" => "Terrorism", "details" => "Acts intended to cause mass harm or fear", "penalty" => "Life imprisonment"],
      ["offence" => "Genocide", "details" => "Systematic destruction of a group", "penalty" => "Life imprisonment or capital punishment"],
    ],
    "severity" => "Extreme"
  ]
];
?>


<!DOCTYPE html>
<html>
<head>
  <title>Law Book</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

  <style>
    /* Panel Styling */
    .panel-danger {
      border: 1px solid #b71c1c;
      border-radius: 6px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    .panel-heading {
      background: #b71c1c;
      color: #fff;
      font-size: 18px;
      font-weight: bold;
      padding: 12px;
      border-top-left-radius: 6px;
      border-top-right-radius: 6px;
    }

    /* Table Styling */
    .table th {
      background: #f5f5f5;
      font-weight: 600;
      text-align: center;
    }
    .table td {
      vertical-align: middle;
    }
    .table-hover tbody tr:hover {
      background-color: #f9f9f9;
      transition: background 0.3s ease;
    }

    /* Clickable Row */
    .clickable {
      cursor: pointer;
    }
    .clickable:hover {
      background-color: #f1f1f1;
    }

    /* Inner Table */
    .collapse table {
      margin-top: 10px;
      background: #fafafa;
    }
/* Severity Background Colors */
.severity-low { background-color: #e8f5e9; }        /* Light green */
.severity-medium { background-color: #fff8e1; }     /* Light amber */
.severity-medium-high { background-color: #ffe0b2; }/* Light orange */
.severity-high { background-color: #ffcdd2; }       /* Light red */
.severity-extreme { background-color: #e1bee7; }    /* Light purple */
.severity-variable { background-color: #bbdefb; }   /* Light blue */

/* Keep text readable */
.table td, .table th {
  color: #333;
}

    /* Severity Colors */
    .severity-high td:last-child { color: #d32f2f; font-weight: bold; }
    .severity-medium-high td:last-child { color: #ef6c00; font-weight: bold; }
  </style>
</head>
<body>
  <div class="panel panel-danger">
    <div class="panel-heading">Law Book</div>
    <div class="panel-body">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>Category</th>
            <th>Severity</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($laws as $index => $law): 
            $severityClass = strtolower(str_replace([' ', '–'], '-', $law['severity']));
          ?>
            <tr data-toggle="collapse" data-target="#law-<?php echo $index; ?>" class="clickable severity-<?php echo $severityClass; ?>">
              <td><?php echo $law['category']; ?></td>
              <td><?php echo $law['severity']; ?></td>
            </tr>
            <tr>
              <td colspan="2">
                <div id="law-<?php echo $index; ?>" class="collapse">
                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>Offence</th>
                        <th>Details</th>
                        <th>Penalty</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($law['examples'] as $example): ?>
                        <tr>
                          <td><?php echo $example['offence']; ?></td>
                          <td><?php echo $example['details']; ?></td>
                          <td><?php echo $example['penalty']; ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Bootstrap JS for collapse -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
