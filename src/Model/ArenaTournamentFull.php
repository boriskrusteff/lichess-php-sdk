<?php
/**
 * ArenaTournamentFull
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * Lichess.org API reference
 *
 * # Introduction Welcome to the reference for the Lichess API! Lichess is free/libre, open-source chess server powered by volunteers and donations. - Get help in the [Lichess Discord channel](https://discord.gg/lichess) - API demo app with OAuth2 login and gameplay: [source](https://github.com/lichess-org/api-demo) / [demo](https://lichess-org.github.io/api-demo/) - API UI app with OAuth2 login and endpoint forms: [source](https://github.com/lichess-org/api-ui) / [website](https://lichess.org/api/ui) - [Contribute to this documentation on Github](https://github.com/lichess-org/api) - Check out [Lichess widgets to embed in your website](https://lichess.org/developers) - [Download all Lichess rated games](https://database.lichess.org/) - [Download all Lichess puzzles with themes, ratings and votes](https://database.lichess.org/#puzzles) - [Download all evaluated positions](https://database.lichess.org/#evals)  ## Endpoint All requests go to `https://lichess.org` (unless otherwise specified).  ## Clients - [Python general API](https://github.com/lichess-org/berserk) - [MicroPython general API](https://github.com/mkomon/uberserk) - [Python general API - async](https://pypi.org/project/async-lichess-sdk) - [Python Lichess Bot](https://github.com/lichess-bot-devs/lichess-bot) - [Python Board API for Certabo](https://github.com/haklein/certabo-lichess) - [Java general API](https://github.com/tors42/chariot) - [JavaScript & TypeScript general API](https://github.com/devjiwonchoi/equine) - [LichessNET - C# API Wrapper](https://github.com/Rabergsel/LichessNET) - [.NET general API](https://github.com/Dblike/LichessSharp)  ## Rate limiting All requests are rate limited using various strategies, to ensure the API remains responsive for everyone. Only make one request at a time. If you receive an HTTP response with a [429 status](https://en.wikipedia.org/wiki/List_of_HTTP_status_codes#429), please wait a full minute before resuming API usage.  ## Streaming with ND-JSON Some API endpoints stream their responses as [Newline Delimited JSON a.k.a. **nd-json**](https://github.com/ndjson/ndjson-spec), with one JSON object per line.  Here's a [JavaScript utility function](https://gist.github.com/ornicar/a097406810939cf7be1df8ea30e94f3e) to help reading NDJSON streamed responses.  ## Authentication ### Which authentication method is right for me? [Read about the Lichess API authentication methods and code examples](https://github.com/lichess-org/api/blob/master/example/README.md)  ### Personal Access Token Personal API access tokens allow you to quickly interact with Lichess API without going through an OAuth flow. - [Generate a personal access token](https://lichess.org/account/oauth/token) - `curl https://lichess.org/api/account -H \"Authorization: Bearer {token}\"` - [NodeJS example](https://github.com/lichess-org/api/tree/master/example/oauth-personal-token)  ### Token Security - Keep your tokens secret. Do not share them in public repositories or public forums. - Your tokens can be used to make your account perform arbitrary actions (within the limits of the tokens' scope). You remain responsible for all activities on your account. - Do not hardcode tokens in your application's code. Use environment variables or a secure storage and ensure they are not shipped/exposed to users. Be especially careful that they are not included in frontend bundles or apps that are shipped to users. - If you suspect a token has been compromised, revoke it immediately.  To see your active tokens or revoke them, see [your Personal API access tokens](https://lichess.org/account/oauth/token).  ### Authorization Code Flow with PKCE The authorization code flow with PKCE allows your users to **login with Lichess**. Lichess supports unregistered and public clients (no client authentication, choose any unique client id). The only accepted code challenge method is `S256`. Access tokens are long-lived (expect one year), unless they are revoked. Refresh tokens are not supported.  See the [documentation for the OAuth endpoints](#tag/OAuth) or the [PKCE RFC](https://datatracker.ietf.org/doc/html/rfc7636#section-4) for a precise protocol description.  - [Demo app](https://lichess-org.github.io/api-demo/) - [Minimal client-side example](https://github.com/lichess-org/api/tree/master/example/oauth-app) - [Flask/Python example](https://github.com/lakinwecker/lichess-oauth-flask) - [Java example](https://github.com/tors42/lichess-oauth-pkce-app) - [NodeJS Passport strategy to login with Lichess OAuth2](https://www.npmjs.com/package/passport-lichess)  #### Real life examples - [PyChess](https://github.com/gbtami/pychess-variants) ([source code](https://github.com/gbtami/pychess-variants)) - [Lichess4545](https://www.lichess4545.com/) ([source code](https://github.com/cyanfish/heltour)) - [English Chess Federation](https://ecf.octoknight.com/) - [Rotherham Online Chess](https://rotherhamonlinechess.azurewebsites.net/tournaments)  ### Token format Access tokens and authorization codes match `^[A-Za-z0-9_]+$`. The length of tokens can be increased without notice. Make sure your application can handle at least 512 characters. By convention tokens have a recognizable prefix, but do not rely on this.
 *
 * The version of the OpenAPI document: 2.0.110
 * Contact: contact@lichess.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.18.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Lichess\Model;

use \ArrayAccess;
use \Lichess\ObjectSerializer;

/**
 * ArenaTournamentFull Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class ArenaTournamentFull implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'ArenaTournamentFull';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'id' => 'string',
        'full_name' => 'string',
        'rated' => 'bool',
        'spotlight' => '\Lichess\Model\ArenaTournamentFullSpotlight',
        'berserkable' => 'bool',
        'only_titled' => 'bool',
        'clock' => '\Lichess\Model\Clock',
        'minutes' => 'int',
        'created_by' => 'string',
        'system' => 'string',
        'seconds_to_start' => 'int',
        'seconds_to_finish' => 'int',
        'is_finished' => 'bool',
        'is_recently_finished' => 'bool',
        'pairings_closed' => 'bool',
        'starts_at' => 'string',
        'nb_players' => 'int',
        'verdicts' => '\Lichess\Model\Verdicts',
        'quote' => '\Lichess\Model\ArenaTournamentFullQuote',
        'great_player' => '\Lichess\Model\ArenaTournamentFullGreatPlayer',
        'allow_list' => 'string[]',
        'has_max_rating' => 'bool',
        'max_rating' => '\Lichess\Model\ArenaRatingObj',
        'min_rating' => '\Lichess\Model\ArenaRatingObj',
        'min_rated_games' => '\Lichess\Model\ArenaTournamentMinRatedGames',
        'bots_allowed' => 'bool',
        'min_account_age_in_days' => 'int',
        'perf' => '\Lichess\Model\ArenaTournamentFullPerf',
        'schedule' => '\Lichess\Model\ArenaTournamentFullSchedule',
        'description' => 'string',
        'variant' => 'string',
        'duels' => '\Lichess\Model\ArenaTournamentFullDuelsInner[]',
        'standing' => '\Lichess\Model\ArenaTournamentFullStanding',
        'featured' => '\Lichess\Model\ArenaTournamentFullFeatured',
        'podium' => '\Lichess\Model\ArenaTournamentFullPodiumInner[]',
        'stats' => '\Lichess\Model\ArenaTournamentFullStats',
        'my_username' => 'string'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'id' => null,
        'full_name' => null,
        'rated' => null,
        'spotlight' => null,
        'berserkable' => null,
        'only_titled' => null,
        'clock' => null,
        'minutes' => null,
        'created_by' => null,
        'system' => null,
        'seconds_to_start' => null,
        'seconds_to_finish' => null,
        'is_finished' => null,
        'is_recently_finished' => null,
        'pairings_closed' => null,
        'starts_at' => 'int64',
        'nb_players' => null,
        'verdicts' => null,
        'quote' => null,
        'great_player' => null,
        'allow_list' => null,
        'has_max_rating' => null,
        'max_rating' => null,
        'min_rating' => null,
        'min_rated_games' => null,
        'bots_allowed' => null,
        'min_account_age_in_days' => null,
        'perf' => null,
        'schedule' => null,
        'description' => null,
        'variant' => null,
        'duels' => null,
        'standing' => null,
        'featured' => null,
        'podium' => null,
        'stats' => null,
        'my_username' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'id' => false,
        'full_name' => false,
        'rated' => false,
        'spotlight' => false,
        'berserkable' => false,
        'only_titled' => false,
        'clock' => false,
        'minutes' => false,
        'created_by' => false,
        'system' => false,
        'seconds_to_start' => false,
        'seconds_to_finish' => false,
        'is_finished' => false,
        'is_recently_finished' => false,
        'pairings_closed' => false,
        'starts_at' => false,
        'nb_players' => false,
        'verdicts' => false,
        'quote' => false,
        'great_player' => false,
        'allow_list' => false,
        'has_max_rating' => false,
        'max_rating' => false,
        'min_rating' => false,
        'min_rated_games' => false,
        'bots_allowed' => false,
        'min_account_age_in_days' => false,
        'perf' => false,
        'schedule' => false,
        'description' => false,
        'variant' => false,
        'duels' => false,
        'standing' => false,
        'featured' => false,
        'podium' => false,
        'stats' => false,
        'my_username' => false
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'id' => 'id',
        'full_name' => 'fullName',
        'rated' => 'rated',
        'spotlight' => 'spotlight',
        'berserkable' => 'berserkable',
        'only_titled' => 'onlyTitled',
        'clock' => 'clock',
        'minutes' => 'minutes',
        'created_by' => 'createdBy',
        'system' => 'system',
        'seconds_to_start' => 'secondsToStart',
        'seconds_to_finish' => 'secondsToFinish',
        'is_finished' => 'isFinished',
        'is_recently_finished' => 'isRecentlyFinished',
        'pairings_closed' => 'pairingsClosed',
        'starts_at' => 'startsAt',
        'nb_players' => 'nbPlayers',
        'verdicts' => 'verdicts',
        'quote' => 'quote',
        'great_player' => 'greatPlayer',
        'allow_list' => 'allowList',
        'has_max_rating' => 'hasMaxRating',
        'max_rating' => 'maxRating',
        'min_rating' => 'minRating',
        'min_rated_games' => 'minRatedGames',
        'bots_allowed' => 'botsAllowed',
        'min_account_age_in_days' => 'minAccountAgeInDays',
        'perf' => 'perf',
        'schedule' => 'schedule',
        'description' => 'description',
        'variant' => 'variant',
        'duels' => 'duels',
        'standing' => 'standing',
        'featured' => 'featured',
        'podium' => 'podium',
        'stats' => 'stats',
        'my_username' => 'myUsername'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'id' => 'setId',
        'full_name' => 'setFullName',
        'rated' => 'setRated',
        'spotlight' => 'setSpotlight',
        'berserkable' => 'setBerserkable',
        'only_titled' => 'setOnlyTitled',
        'clock' => 'setClock',
        'minutes' => 'setMinutes',
        'created_by' => 'setCreatedBy',
        'system' => 'setSystem',
        'seconds_to_start' => 'setSecondsToStart',
        'seconds_to_finish' => 'setSecondsToFinish',
        'is_finished' => 'setIsFinished',
        'is_recently_finished' => 'setIsRecentlyFinished',
        'pairings_closed' => 'setPairingsClosed',
        'starts_at' => 'setStartsAt',
        'nb_players' => 'setNbPlayers',
        'verdicts' => 'setVerdicts',
        'quote' => 'setQuote',
        'great_player' => 'setGreatPlayer',
        'allow_list' => 'setAllowList',
        'has_max_rating' => 'setHasMaxRating',
        'max_rating' => 'setMaxRating',
        'min_rating' => 'setMinRating',
        'min_rated_games' => 'setMinRatedGames',
        'bots_allowed' => 'setBotsAllowed',
        'min_account_age_in_days' => 'setMinAccountAgeInDays',
        'perf' => 'setPerf',
        'schedule' => 'setSchedule',
        'description' => 'setDescription',
        'variant' => 'setVariant',
        'duels' => 'setDuels',
        'standing' => 'setStanding',
        'featured' => 'setFeatured',
        'podium' => 'setPodium',
        'stats' => 'setStats',
        'my_username' => 'setMyUsername'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'id' => 'getId',
        'full_name' => 'getFullName',
        'rated' => 'getRated',
        'spotlight' => 'getSpotlight',
        'berserkable' => 'getBerserkable',
        'only_titled' => 'getOnlyTitled',
        'clock' => 'getClock',
        'minutes' => 'getMinutes',
        'created_by' => 'getCreatedBy',
        'system' => 'getSystem',
        'seconds_to_start' => 'getSecondsToStart',
        'seconds_to_finish' => 'getSecondsToFinish',
        'is_finished' => 'getIsFinished',
        'is_recently_finished' => 'getIsRecentlyFinished',
        'pairings_closed' => 'getPairingsClosed',
        'starts_at' => 'getStartsAt',
        'nb_players' => 'getNbPlayers',
        'verdicts' => 'getVerdicts',
        'quote' => 'getQuote',
        'great_player' => 'getGreatPlayer',
        'allow_list' => 'getAllowList',
        'has_max_rating' => 'getHasMaxRating',
        'max_rating' => 'getMaxRating',
        'min_rating' => 'getMinRating',
        'min_rated_games' => 'getMinRatedGames',
        'bots_allowed' => 'getBotsAllowed',
        'min_account_age_in_days' => 'getMinAccountAgeInDays',
        'perf' => 'getPerf',
        'schedule' => 'getSchedule',
        'description' => 'getDescription',
        'variant' => 'getVariant',
        'duels' => 'getDuels',
        'standing' => 'getStanding',
        'featured' => 'getFeatured',
        'podium' => 'getPodium',
        'stats' => 'getStats',
        'my_username' => 'getMyUsername'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('id', $data ?? [], null);
        $this->setIfExists('full_name', $data ?? [], null);
        $this->setIfExists('rated', $data ?? [], null);
        $this->setIfExists('spotlight', $data ?? [], null);
        $this->setIfExists('berserkable', $data ?? [], null);
        $this->setIfExists('only_titled', $data ?? [], null);
        $this->setIfExists('clock', $data ?? [], null);
        $this->setIfExists('minutes', $data ?? [], null);
        $this->setIfExists('created_by', $data ?? [], null);
        $this->setIfExists('system', $data ?? [], null);
        $this->setIfExists('seconds_to_start', $data ?? [], null);
        $this->setIfExists('seconds_to_finish', $data ?? [], null);
        $this->setIfExists('is_finished', $data ?? [], null);
        $this->setIfExists('is_recently_finished', $data ?? [], null);
        $this->setIfExists('pairings_closed', $data ?? [], null);
        $this->setIfExists('starts_at', $data ?? [], null);
        $this->setIfExists('nb_players', $data ?? [], null);
        $this->setIfExists('verdicts', $data ?? [], null);
        $this->setIfExists('quote', $data ?? [], null);
        $this->setIfExists('great_player', $data ?? [], null);
        $this->setIfExists('allow_list', $data ?? [], null);
        $this->setIfExists('has_max_rating', $data ?? [], null);
        $this->setIfExists('max_rating', $data ?? [], null);
        $this->setIfExists('min_rating', $data ?? [], null);
        $this->setIfExists('min_rated_games', $data ?? [], null);
        $this->setIfExists('bots_allowed', $data ?? [], null);
        $this->setIfExists('min_account_age_in_days', $data ?? [], null);
        $this->setIfExists('perf', $data ?? [], null);
        $this->setIfExists('schedule', $data ?? [], null);
        $this->setIfExists('description', $data ?? [], null);
        $this->setIfExists('variant', $data ?? [], null);
        $this->setIfExists('duels', $data ?? [], null);
        $this->setIfExists('standing', $data ?? [], null);
        $this->setIfExists('featured', $data ?? [], null);
        $this->setIfExists('podium', $data ?? [], null);
        $this->setIfExists('stats', $data ?? [], null);
        $this->setIfExists('my_username', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->openAPINullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
        }
        if ($this->container['full_name'] === null) {
            $invalidProperties[] = "'full_name' can't be null";
        }
        if ($this->container['clock'] === null) {
            $invalidProperties[] = "'clock' can't be null";
        }
        if ($this->container['nb_players'] === null) {
            $invalidProperties[] = "'nb_players' can't be null";
        }
        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets id
     *
     * @return string
     */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param string $id id
     *
     * @return self
     */
    public function setId($id)
    {
        if (is_null($id)) {
            throw new \InvalidArgumentException('non-nullable id cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * Gets full_name
     *
     * @return string
     */
    public function getFullName()
    {
        return $this->container['full_name'];
    }

    /**
     * Sets full_name
     *
     * @param string $full_name full_name
     *
     * @return self
     */
    public function setFullName($full_name)
    {
        if (is_null($full_name)) {
            throw new \InvalidArgumentException('non-nullable full_name cannot be null');
        }
        $this->container['full_name'] = $full_name;

        return $this;
    }

    /**
     * Gets rated
     *
     * @return bool|null
     */
    public function getRated()
    {
        return $this->container['rated'];
    }

    /**
     * Sets rated
     *
     * @param bool|null $rated rated
     *
     * @return self
     */
    public function setRated($rated)
    {
        if (is_null($rated)) {
            throw new \InvalidArgumentException('non-nullable rated cannot be null');
        }
        $this->container['rated'] = $rated;

        return $this;
    }

    /**
     * Gets spotlight
     *
     * @return \Lichess\Model\ArenaTournamentFullSpotlight|null
     */
    public function getSpotlight()
    {
        return $this->container['spotlight'];
    }

    /**
     * Sets spotlight
     *
     * @param \Lichess\Model\ArenaTournamentFullSpotlight|null $spotlight spotlight
     *
     * @return self
     */
    public function setSpotlight($spotlight)
    {
        if (is_null($spotlight)) {
            throw new \InvalidArgumentException('non-nullable spotlight cannot be null');
        }
        $this->container['spotlight'] = $spotlight;

        return $this;
    }

    /**
     * Gets berserkable
     *
     * @return bool|null
     */
    public function getBerserkable()
    {
        return $this->container['berserkable'];
    }

    /**
     * Sets berserkable
     *
     * @param bool|null $berserkable berserkable
     *
     * @return self
     */
    public function setBerserkable($berserkable)
    {
        if (is_null($berserkable)) {
            throw new \InvalidArgumentException('non-nullable berserkable cannot be null');
        }
        $this->container['berserkable'] = $berserkable;

        return $this;
    }

    /**
     * Gets only_titled
     *
     * @return bool|null
     */
    public function getOnlyTitled()
    {
        return $this->container['only_titled'];
    }

    /**
     * Sets only_titled
     *
     * @param bool|null $only_titled only_titled
     *
     * @return self
     */
    public function setOnlyTitled($only_titled)
    {
        if (is_null($only_titled)) {
            throw new \InvalidArgumentException('non-nullable only_titled cannot be null');
        }
        $this->container['only_titled'] = $only_titled;

        return $this;
    }

    /**
     * Gets clock
     *
     * @return \Lichess\Model\Clock
     */
    public function getClock()
    {
        return $this->container['clock'];
    }

    /**
     * Sets clock
     *
     * @param \Lichess\Model\Clock $clock clock
     *
     * @return self
     */
    public function setClock($clock)
    {
        if (is_null($clock)) {
            throw new \InvalidArgumentException('non-nullable clock cannot be null');
        }
        $this->container['clock'] = $clock;

        return $this;
    }

    /**
     * Gets minutes
     *
     * @return int|null
     */
    public function getMinutes()
    {
        return $this->container['minutes'];
    }

    /**
     * Sets minutes
     *
     * @param int|null $minutes minutes
     *
     * @return self
     */
    public function setMinutes($minutes)
    {
        if (is_null($minutes)) {
            throw new \InvalidArgumentException('non-nullable minutes cannot be null');
        }
        $this->container['minutes'] = $minutes;

        return $this;
    }

    /**
     * Gets created_by
     *
     * @return string|null
     */
    public function getCreatedBy()
    {
        return $this->container['created_by'];
    }

    /**
     * Sets created_by
     *
     * @param string|null $created_by created_by
     *
     * @return self
     */
    public function setCreatedBy($created_by)
    {
        if (is_null($created_by)) {
            throw new \InvalidArgumentException('non-nullable created_by cannot be null');
        }
        $this->container['created_by'] = $created_by;

        return $this;
    }

    /**
     * Gets system
     *
     * @return string|null
     */
    public function getSystem()
    {
        return $this->container['system'];
    }

    /**
     * Sets system
     *
     * @param string|null $system system
     *
     * @return self
     */
    public function setSystem($system)
    {
        if (is_null($system)) {
            throw new \InvalidArgumentException('non-nullable system cannot be null');
        }
        $this->container['system'] = $system;

        return $this;
    }

    /**
     * Gets seconds_to_start
     *
     * @return int|null
     */
    public function getSecondsToStart()
    {
        return $this->container['seconds_to_start'];
    }

    /**
     * Sets seconds_to_start
     *
     * @param int|null $seconds_to_start seconds_to_start
     *
     * @return self
     */
    public function setSecondsToStart($seconds_to_start)
    {
        if (is_null($seconds_to_start)) {
            throw new \InvalidArgumentException('non-nullable seconds_to_start cannot be null');
        }
        $this->container['seconds_to_start'] = $seconds_to_start;

        return $this;
    }

    /**
     * Gets seconds_to_finish
     *
     * @return int|null
     */
    public function getSecondsToFinish()
    {
        return $this->container['seconds_to_finish'];
    }

    /**
     * Sets seconds_to_finish
     *
     * @param int|null $seconds_to_finish seconds_to_finish
     *
     * @return self
     */
    public function setSecondsToFinish($seconds_to_finish)
    {
        if (is_null($seconds_to_finish)) {
            throw new \InvalidArgumentException('non-nullable seconds_to_finish cannot be null');
        }
        $this->container['seconds_to_finish'] = $seconds_to_finish;

        return $this;
    }

    /**
     * Gets is_finished
     *
     * @return bool|null
     */
    public function getIsFinished()
    {
        return $this->container['is_finished'];
    }

    /**
     * Sets is_finished
     *
     * @param bool|null $is_finished is_finished
     *
     * @return self
     */
    public function setIsFinished($is_finished)
    {
        if (is_null($is_finished)) {
            throw new \InvalidArgumentException('non-nullable is_finished cannot be null');
        }
        $this->container['is_finished'] = $is_finished;

        return $this;
    }

    /**
     * Gets is_recently_finished
     *
     * @return bool|null
     */
    public function getIsRecentlyFinished()
    {
        return $this->container['is_recently_finished'];
    }

    /**
     * Sets is_recently_finished
     *
     * @param bool|null $is_recently_finished is_recently_finished
     *
     * @return self
     */
    public function setIsRecentlyFinished($is_recently_finished)
    {
        if (is_null($is_recently_finished)) {
            throw new \InvalidArgumentException('non-nullable is_recently_finished cannot be null');
        }
        $this->container['is_recently_finished'] = $is_recently_finished;

        return $this;
    }

    /**
     * Gets pairings_closed
     *
     * @return bool|null
     */
    public function getPairingsClosed()
    {
        return $this->container['pairings_closed'];
    }

    /**
     * Sets pairings_closed
     *
     * @param bool|null $pairings_closed pairings_closed
     *
     * @return self
     */
    public function setPairingsClosed($pairings_closed)
    {
        if (is_null($pairings_closed)) {
            throw new \InvalidArgumentException('non-nullable pairings_closed cannot be null');
        }
        $this->container['pairings_closed'] = $pairings_closed;

        return $this;
    }

    /**
     * Gets starts_at
     *
     * @return string|null
     */
    public function getStartsAt()
    {
        return $this->container['starts_at'];
    }

    /**
     * Sets starts_at
     *
     * @param string|null $starts_at starts_at
     *
     * @return self
     */
    public function setStartsAt($starts_at)
    {
        if (is_null($starts_at)) {
            throw new \InvalidArgumentException('non-nullable starts_at cannot be null');
        }
        $this->container['starts_at'] = $starts_at;

        return $this;
    }

    /**
     * Gets nb_players
     *
     * @return int
     */
    public function getNbPlayers()
    {
        return $this->container['nb_players'];
    }

    /**
     * Sets nb_players
     *
     * @param int $nb_players nb_players
     *
     * @return self
     */
    public function setNbPlayers($nb_players)
    {
        if (is_null($nb_players)) {
            throw new \InvalidArgumentException('non-nullable nb_players cannot be null');
        }
        $this->container['nb_players'] = $nb_players;

        return $this;
    }

    /**
     * Gets verdicts
     *
     * @return \Lichess\Model\Verdicts|null
     */
    public function getVerdicts()
    {
        return $this->container['verdicts'];
    }

    /**
     * Sets verdicts
     *
     * @param \Lichess\Model\Verdicts|null $verdicts verdicts
     *
     * @return self
     */
    public function setVerdicts($verdicts)
    {
        if (is_null($verdicts)) {
            throw new \InvalidArgumentException('non-nullable verdicts cannot be null');
        }
        $this->container['verdicts'] = $verdicts;

        return $this;
    }

    /**
     * Gets quote
     *
     * @return \Lichess\Model\ArenaTournamentFullQuote|null
     */
    public function getQuote()
    {
        return $this->container['quote'];
    }

    /**
     * Sets quote
     *
     * @param \Lichess\Model\ArenaTournamentFullQuote|null $quote quote
     *
     * @return self
     */
    public function setQuote($quote)
    {
        if (is_null($quote)) {
            throw new \InvalidArgumentException('non-nullable quote cannot be null');
        }
        $this->container['quote'] = $quote;

        return $this;
    }

    /**
     * Gets great_player
     *
     * @return \Lichess\Model\ArenaTournamentFullGreatPlayer|null
     */
    public function getGreatPlayer()
    {
        return $this->container['great_player'];
    }

    /**
     * Sets great_player
     *
     * @param \Lichess\Model\ArenaTournamentFullGreatPlayer|null $great_player great_player
     *
     * @return self
     */
    public function setGreatPlayer($great_player)
    {
        if (is_null($great_player)) {
            throw new \InvalidArgumentException('non-nullable great_player cannot be null');
        }
        $this->container['great_player'] = $great_player;

        return $this;
    }

    /**
     * Gets allow_list
     *
     * @return string[]|null
     */
    public function getAllowList()
    {
        return $this->container['allow_list'];
    }

    /**
     * Sets allow_list
     *
     * @param string[]|null $allow_list List of usernames allowed to join the tournament
     *
     * @return self
     */
    public function setAllowList($allow_list)
    {
        if (is_null($allow_list)) {
            throw new \InvalidArgumentException('non-nullable allow_list cannot be null');
        }
        $this->container['allow_list'] = $allow_list;

        return $this;
    }

    /**
     * Gets has_max_rating
     *
     * @return bool|null
     */
    public function getHasMaxRating()
    {
        return $this->container['has_max_rating'];
    }

    /**
     * Sets has_max_rating
     *
     * @param bool|null $has_max_rating has_max_rating
     *
     * @return self
     */
    public function setHasMaxRating($has_max_rating)
    {
        if (is_null($has_max_rating)) {
            throw new \InvalidArgumentException('non-nullable has_max_rating cannot be null');
        }
        $this->container['has_max_rating'] = $has_max_rating;

        return $this;
    }

    /**
     * Gets max_rating
     *
     * @return \Lichess\Model\ArenaRatingObj|null
     */
    public function getMaxRating()
    {
        return $this->container['max_rating'];
    }

    /**
     * Sets max_rating
     *
     * @param \Lichess\Model\ArenaRatingObj|null $max_rating max_rating
     *
     * @return self
     */
    public function setMaxRating($max_rating)
    {
        if (is_null($max_rating)) {
            throw new \InvalidArgumentException('non-nullable max_rating cannot be null');
        }
        $this->container['max_rating'] = $max_rating;

        return $this;
    }

    /**
     * Gets min_rating
     *
     * @return \Lichess\Model\ArenaRatingObj|null
     */
    public function getMinRating()
    {
        return $this->container['min_rating'];
    }

    /**
     * Sets min_rating
     *
     * @param \Lichess\Model\ArenaRatingObj|null $min_rating min_rating
     *
     * @return self
     */
    public function setMinRating($min_rating)
    {
        if (is_null($min_rating)) {
            throw new \InvalidArgumentException('non-nullable min_rating cannot be null');
        }
        $this->container['min_rating'] = $min_rating;

        return $this;
    }

    /**
     * Gets min_rated_games
     *
     * @return \Lichess\Model\ArenaTournamentMinRatedGames|null
     */
    public function getMinRatedGames()
    {
        return $this->container['min_rated_games'];
    }

    /**
     * Sets min_rated_games
     *
     * @param \Lichess\Model\ArenaTournamentMinRatedGames|null $min_rated_games min_rated_games
     *
     * @return self
     */
    public function setMinRatedGames($min_rated_games)
    {
        if (is_null($min_rated_games)) {
            throw new \InvalidArgumentException('non-nullable min_rated_games cannot be null');
        }
        $this->container['min_rated_games'] = $min_rated_games;

        return $this;
    }

    /**
     * Gets bots_allowed
     *
     * @return bool|null
     */
    public function getBotsAllowed()
    {
        return $this->container['bots_allowed'];
    }

    /**
     * Sets bots_allowed
     *
     * @param bool|null $bots_allowed bots_allowed
     *
     * @return self
     */
    public function setBotsAllowed($bots_allowed)
    {
        if (is_null($bots_allowed)) {
            throw new \InvalidArgumentException('non-nullable bots_allowed cannot be null');
        }
        $this->container['bots_allowed'] = $bots_allowed;

        return $this;
    }

    /**
     * Gets min_account_age_in_days
     *
     * @return int|null
     */
    public function getMinAccountAgeInDays()
    {
        return $this->container['min_account_age_in_days'];
    }

    /**
     * Sets min_account_age_in_days
     *
     * @param int|null $min_account_age_in_days min_account_age_in_days
     *
     * @return self
     */
    public function setMinAccountAgeInDays($min_account_age_in_days)
    {
        if (is_null($min_account_age_in_days)) {
            throw new \InvalidArgumentException('non-nullable min_account_age_in_days cannot be null');
        }
        $this->container['min_account_age_in_days'] = $min_account_age_in_days;

        return $this;
    }

    /**
     * Gets perf
     *
     * @return \Lichess\Model\ArenaTournamentFullPerf|null
     */
    public function getPerf()
    {
        return $this->container['perf'];
    }

    /**
     * Sets perf
     *
     * @param \Lichess\Model\ArenaTournamentFullPerf|null $perf perf
     *
     * @return self
     */
    public function setPerf($perf)
    {
        if (is_null($perf)) {
            throw new \InvalidArgumentException('non-nullable perf cannot be null');
        }
        $this->container['perf'] = $perf;

        return $this;
    }

    /**
     * Gets schedule
     *
     * @return \Lichess\Model\ArenaTournamentFullSchedule|null
     */
    public function getSchedule()
    {
        return $this->container['schedule'];
    }

    /**
     * Sets schedule
     *
     * @param \Lichess\Model\ArenaTournamentFullSchedule|null $schedule schedule
     *
     * @return self
     */
    public function setSchedule($schedule)
    {
        if (is_null($schedule)) {
            throw new \InvalidArgumentException('non-nullable schedule cannot be null');
        }
        $this->container['schedule'] = $schedule;

        return $this;
    }

    /**
     * Gets description
     *
     * @return string|null
     */
    public function getDescription()
    {
        return $this->container['description'];
    }

    /**
     * Sets description
     *
     * @param string|null $description description
     *
     * @return self
     */
    public function setDescription($description)
    {
        if (is_null($description)) {
            throw new \InvalidArgumentException('non-nullable description cannot be null');
        }
        $this->container['description'] = $description;

        return $this;
    }

    /**
     * Gets variant
     *
     * @return string|null
     */
    public function getVariant()
    {
        return $this->container['variant'];
    }

    /**
     * Sets variant
     *
     * @param string|null $variant variant
     *
     * @return self
     */
    public function setVariant($variant)
    {
        if (is_null($variant)) {
            throw new \InvalidArgumentException('non-nullable variant cannot be null');
        }
        $this->container['variant'] = $variant;

        return $this;
    }

    /**
     * Gets duels
     *
     * @return \Lichess\Model\ArenaTournamentFullDuelsInner[]|null
     */
    public function getDuels()
    {
        return $this->container['duels'];
    }

    /**
     * Sets duels
     *
     * @param \Lichess\Model\ArenaTournamentFullDuelsInner[]|null $duels duels
     *
     * @return self
     */
    public function setDuels($duels)
    {
        if (is_null($duels)) {
            throw new \InvalidArgumentException('non-nullable duels cannot be null');
        }
        $this->container['duels'] = $duels;

        return $this;
    }

    /**
     * Gets standing
     *
     * @return \Lichess\Model\ArenaTournamentFullStanding|null
     */
    public function getStanding()
    {
        return $this->container['standing'];
    }

    /**
     * Sets standing
     *
     * @param \Lichess\Model\ArenaTournamentFullStanding|null $standing standing
     *
     * @return self
     */
    public function setStanding($standing)
    {
        if (is_null($standing)) {
            throw new \InvalidArgumentException('non-nullable standing cannot be null');
        }
        $this->container['standing'] = $standing;

        return $this;
    }

    /**
     * Gets featured
     *
     * @return \Lichess\Model\ArenaTournamentFullFeatured|null
     */
    public function getFeatured()
    {
        return $this->container['featured'];
    }

    /**
     * Sets featured
     *
     * @param \Lichess\Model\ArenaTournamentFullFeatured|null $featured featured
     *
     * @return self
     */
    public function setFeatured($featured)
    {
        if (is_null($featured)) {
            throw new \InvalidArgumentException('non-nullable featured cannot be null');
        }
        $this->container['featured'] = $featured;

        return $this;
    }

    /**
     * Gets podium
     *
     * @return \Lichess\Model\ArenaTournamentFullPodiumInner[]|null
     */
    public function getPodium()
    {
        return $this->container['podium'];
    }

    /**
     * Sets podium
     *
     * @param \Lichess\Model\ArenaTournamentFullPodiumInner[]|null $podium podium
     *
     * @return self
     */
    public function setPodium($podium)
    {
        if (is_null($podium)) {
            throw new \InvalidArgumentException('non-nullable podium cannot be null');
        }
        $this->container['podium'] = $podium;

        return $this;
    }

    /**
     * Gets stats
     *
     * @return \Lichess\Model\ArenaTournamentFullStats|null
     */
    public function getStats()
    {
        return $this->container['stats'];
    }

    /**
     * Sets stats
     *
     * @param \Lichess\Model\ArenaTournamentFullStats|null $stats stats
     *
     * @return self
     */
    public function setStats($stats)
    {
        if (is_null($stats)) {
            throw new \InvalidArgumentException('non-nullable stats cannot be null');
        }
        $this->container['stats'] = $stats;

        return $this;
    }

    /**
     * Gets my_username
     *
     * @return string|null
     */
    public function getMyUsername()
    {
        return $this->container['my_username'];
    }

    /**
     * Sets my_username
     *
     * @param string|null $my_username my_username
     *
     * @return self
     */
    public function setMyUsername($my_username)
    {
        if (is_null($my_username)) {
            throw new \InvalidArgumentException('non-nullable my_username cannot be null');
        }
        $this->container['my_username'] = $my_username;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


