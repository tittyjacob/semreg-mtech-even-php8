-- M.Tech semester registration table definition only; no student records.
CREATE TABLE `registration` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `admno` text,
  `rollno` text,
  `branch` text,
  `batch` text,
  `semester` text,
  `category` text,
  `credit_date` text,
  `credits` text,
  `hostlier` text,
  `hostel_dues` text,
  `scst` text,
  `present_address` text,
  `present_phone` text,
  `permanent_address` text,
  `parent_phone` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
