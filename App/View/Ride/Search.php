<?php

namespace App\View\Ride;

class Search
	{
	public function __construct(private readonly \App\View\Page $page)
		{
		}

	public function csvSearch() : string
		{
		$button = new \PHPFUI\Button($name = 'Download .csv');
		$modal = $this->getDateRangeModal($button, $_GET, $name);
		$output = new \PHPFUI\Container();
		$output->add($button);

		if (! empty($_GET['start']) && ! empty($_GET['end']))
			{
			$rideTable = new \App\Table\Ride();
			$rides = $rideTable->find($_GET);
			$model = new \App\Model\Ride();
			$model->downloadCSV($rides);
			}
		else
			{
			$modal->showOnPageLoad();
			}

		return "{$output}";
		}

	/**
	 * @param array<string,string> $parameters
	 */
	public function getDateRangeModal(\PHPFUI\HTML5Element $modalLink, array $parameters, string $name = 'Search Rides', string $buttonName = '') : \PHPFUI\Reveal
		{
		$queryDialog = new \App\View\Ride\QueryDialog($this->page);

		return $queryDialog->getDateRangeModal($modalLink, $_GET, $name, $buttonName);
		}

	public function list() : \PHPFUI\Container
		{
		$button = new \PHPFUI\Button($name = 'Search Rides');
		$modal = $this->getDateRangeModal($button, $_GET, $name);
		$output = new \PHPFUI\Container();
		$output->add($button);

		if (! empty($_GET['start']) && ! empty($_GET['end']))
			{
			$view = new \App\View\Rides($this->page);
			$rideTable = new \App\Table\Ride();
			$rides = $rideTable->find($_GET);
			$output->add($view->schedule($rides, 'No Rides found'));

			if (\count($rides))
				{
				$output->add($button);
				}
			}
		else
			{
			$modal->showOnPageLoad();
			}

		return $output;
		}
	}
