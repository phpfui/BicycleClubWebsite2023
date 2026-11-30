<?php

namespace App\Cron\Job;

class MonthlyLeaders extends \App\Cron\BaseJob
	{
	public function getDescription() : string
		{
		return 'Email the Monthly Leader report the the Rides Chair';
		}

	/** @param array<string, string> $parameters */
	public function run(array $parameters = []) : void
		{
		$settings = new \App\Table\Setting();
		$rideTable = new \App\Table\Ride();
		$memberPicker = new \App\Model\MemberPicker('Rides Chair');
		$ridesChair = $memberPicker->getMember();
		$day = $this->controller->runningAtDay();
		$month = $this->controller->runningAtMonth();
		$year = $this->controller->runningAtYear();
		$endDate = \App\Tools\Date::makeString($year, $month, $day);

		if (0 == --$month)
			{
			$month = 12;
			$year -= 1;
			}
		$startDate = \App\Tools\Date::makeString($year, $month, $day);

		$file = new \App\Tools\TempFile('monthlyLeaders');
		$csv = new \App\Tools\CSV\FileWriter($file, download:false);

		\App\Report\MonthlyLeaders::getCSV($csv, [0], $startDate, $endDate);

		unset($csv);
		$title = $settings->value('clubAbbrev') . " Monthly Ride Leaders {$startDate} -> {$endDate}";
		$email = new \App\Tools\EMail();
		$email->setSubject($title);
		$email->addAttachment($file, $fileName = \str_replace(' ', '_', $title) . '.csv');
		$email->setBody('See attached file ' . $fileName);
		$email->setFromMember($ridesChair);
		$email->addToMember($ridesChair);
		$memberTable = new \App\Table\Member();
		$memberTable->getMembersWithPermission('Ride Coordinator');

		foreach ($memberTable->getArrayCursor() as $member)
			{
			$email->addCCMember($member);
			}
		$email->send();
		}

	public function willRun() : bool
		{
		return $this->controller->runAt(4, 15) && $this->controller->runDayOfMonth(15);
		}
	}
