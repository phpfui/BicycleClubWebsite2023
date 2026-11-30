<?php

namespace App\Report;

class MonthlyLeaders
	{
	/**
	 * @param array<int> $categories
	 */
	public static function getCSV(\App\Tools\CSV\FileWriter $csv, array $categories, string $startDate, string $endDate) : void
		{
		$rides = new \App\Table\Ride()->getLeadersRides($categories, $startDate, $endDate);
		$leaderRides = [];

		foreach ($rides as $ride)
			{
			if (! isset($leaderRides[$ride->memberId]))
				{
				$leaderRides[$ride->memberId] = [];
				}
			$leaderRides[$ride->memberId][] = $ride->rideDate;
			}
		$csv->addHeaderRow(false);
		$range = $startDate . ' through ' . $endDate;
		$csv->outputRow(['Full Name', 'First Name', 'Last Name', 'Total Rides', 'Dates Led ' . $range]);

		foreach ($leaderRides as $memberId => $datesLed)
			{
			$member = new \App\Record\Member($memberId);
			$member->firstName = \html_entity_decode($member->firstName);
			$member->lastName = \html_entity_decode($member->lastName);
			$row = [$member->firstName . ' ' . $member->lastName, $member->firstName, $member->lastName,
				\count($datesLed), ];

			foreach ($datesLed as $date)
				{
				$row[] = $date;
				}
			$csv->outputRow($row);
			}
		}
	}
