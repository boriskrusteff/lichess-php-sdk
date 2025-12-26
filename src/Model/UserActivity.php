<?php
/**
 * UserActivity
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
 * UserActivity Class Doc Comment
 *
 * @category Class
 * @package  Lichess
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class UserActivity implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $openAPIModelName = 'UserActivity';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $openAPITypes = [
        'interval' => '\Lichess\Model\UserActivityInterval',
        'games' => '\Lichess\Model\UserActivityGames',
        'puzzles' => '\Lichess\Model\UserActivityPuzzles',
        'storm' => '\Lichess\Model\PuzzleModePerf',
        'racer' => '\Lichess\Model\PuzzleModePerf',
        'streak' => '\Lichess\Model\PuzzleModePerf',
        'tournaments' => '\Lichess\Model\UserActivityTournaments',
        'practice' => '\Lichess\Model\UserActivityPracticeInner[]',
        'simuls' => 'string[]',
        'correspondence_moves' => '\Lichess\Model\UserActivityCorrespondenceMoves',
        'correspondence_ends' => '\Lichess\Model\UserActivityCorrespondenceEnds',
        'follows' => '\Lichess\Model\UserActivityFollows',
        'studies' => '\Lichess\Model\UserActivityTournamentsBestInnerTournament[]',
        'teams' => '\Lichess\Model\UserActivityTeamsInner[]',
        'posts' => '\Lichess\Model\UserActivityPostsInner[]',
        'patron' => '\Lichess\Model\UserActivityPatron',
        'stream' => 'bool'
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $openAPIFormats = [
        'interval' => null,
        'games' => null,
        'puzzles' => null,
        'storm' => null,
        'racer' => null,
        'streak' => null,
        'tournaments' => null,
        'practice' => null,
        'simuls' => null,
        'correspondence_moves' => null,
        'correspondence_ends' => null,
        'follows' => null,
        'studies' => null,
        'teams' => null,
        'posts' => null,
        'patron' => null,
        'stream' => null
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $openAPINullables = [
        'interval' => false,
        'games' => false,
        'puzzles' => false,
        'storm' => false,
        'racer' => false,
        'streak' => false,
        'tournaments' => false,
        'practice' => false,
        'simuls' => false,
        'correspondence_moves' => false,
        'correspondence_ends' => false,
        'follows' => false,
        'studies' => false,
        'teams' => false,
        'posts' => false,
        'patron' => false,
        'stream' => false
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
        'interval' => 'interval',
        'games' => 'games',
        'puzzles' => 'puzzles',
        'storm' => 'storm',
        'racer' => 'racer',
        'streak' => 'streak',
        'tournaments' => 'tournaments',
        'practice' => 'practice',
        'simuls' => 'simuls',
        'correspondence_moves' => 'correspondenceMoves',
        'correspondence_ends' => 'correspondenceEnds',
        'follows' => 'follows',
        'studies' => 'studies',
        'teams' => 'teams',
        'posts' => 'posts',
        'patron' => 'patron',
        'stream' => 'stream'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'interval' => 'setInterval',
        'games' => 'setGames',
        'puzzles' => 'setPuzzles',
        'storm' => 'setStorm',
        'racer' => 'setRacer',
        'streak' => 'setStreak',
        'tournaments' => 'setTournaments',
        'practice' => 'setPractice',
        'simuls' => 'setSimuls',
        'correspondence_moves' => 'setCorrespondenceMoves',
        'correspondence_ends' => 'setCorrespondenceEnds',
        'follows' => 'setFollows',
        'studies' => 'setStudies',
        'teams' => 'setTeams',
        'posts' => 'setPosts',
        'patron' => 'setPatron',
        'stream' => 'setStream'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'interval' => 'getInterval',
        'games' => 'getGames',
        'puzzles' => 'getPuzzles',
        'storm' => 'getStorm',
        'racer' => 'getRacer',
        'streak' => 'getStreak',
        'tournaments' => 'getTournaments',
        'practice' => 'getPractice',
        'simuls' => 'getSimuls',
        'correspondence_moves' => 'getCorrespondenceMoves',
        'correspondence_ends' => 'getCorrespondenceEnds',
        'follows' => 'getFollows',
        'studies' => 'getStudies',
        'teams' => 'getTeams',
        'posts' => 'getPosts',
        'patron' => 'getPatron',
        'stream' => 'getStream'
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
        $this->setIfExists('interval', $data ?? [], null);
        $this->setIfExists('games', $data ?? [], null);
        $this->setIfExists('puzzles', $data ?? [], null);
        $this->setIfExists('storm', $data ?? [], null);
        $this->setIfExists('racer', $data ?? [], null);
        $this->setIfExists('streak', $data ?? [], null);
        $this->setIfExists('tournaments', $data ?? [], null);
        $this->setIfExists('practice', $data ?? [], null);
        $this->setIfExists('simuls', $data ?? [], null);
        $this->setIfExists('correspondence_moves', $data ?? [], null);
        $this->setIfExists('correspondence_ends', $data ?? [], null);
        $this->setIfExists('follows', $data ?? [], null);
        $this->setIfExists('studies', $data ?? [], null);
        $this->setIfExists('teams', $data ?? [], null);
        $this->setIfExists('posts', $data ?? [], null);
        $this->setIfExists('patron', $data ?? [], null);
        $this->setIfExists('stream', $data ?? [], null);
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

        if ($this->container['interval'] === null) {
            $invalidProperties[] = "'interval' can't be null";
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
     * Gets interval
     *
     * @return \Lichess\Model\UserActivityInterval
     */
    public function getInterval()
    {
        return $this->container['interval'];
    }

    /**
     * Sets interval
     *
     * @param \Lichess\Model\UserActivityInterval $interval interval
     *
     * @return self
     */
    public function setInterval($interval)
    {
        if (is_null($interval)) {
            throw new \InvalidArgumentException('non-nullable interval cannot be null');
        }
        $this->container['interval'] = $interval;

        return $this;
    }

    /**
     * Gets games
     *
     * @return \Lichess\Model\UserActivityGames|null
     */
    public function getGames()
    {
        return $this->container['games'];
    }

    /**
     * Sets games
     *
     * @param \Lichess\Model\UserActivityGames|null $games games
     *
     * @return self
     */
    public function setGames($games)
    {
        if (is_null($games)) {
            throw new \InvalidArgumentException('non-nullable games cannot be null');
        }
        $this->container['games'] = $games;

        return $this;
    }

    /**
     * Gets puzzles
     *
     * @return \Lichess\Model\UserActivityPuzzles|null
     */
    public function getPuzzles()
    {
        return $this->container['puzzles'];
    }

    /**
     * Sets puzzles
     *
     * @param \Lichess\Model\UserActivityPuzzles|null $puzzles puzzles
     *
     * @return self
     */
    public function setPuzzles($puzzles)
    {
        if (is_null($puzzles)) {
            throw new \InvalidArgumentException('non-nullable puzzles cannot be null');
        }
        $this->container['puzzles'] = $puzzles;

        return $this;
    }

    /**
     * Gets storm
     *
     * @return \Lichess\Model\PuzzleModePerf|null
     */
    public function getStorm()
    {
        return $this->container['storm'];
    }

    /**
     * Sets storm
     *
     * @param \Lichess\Model\PuzzleModePerf|null $storm storm
     *
     * @return self
     */
    public function setStorm($storm)
    {
        if (is_null($storm)) {
            throw new \InvalidArgumentException('non-nullable storm cannot be null');
        }
        $this->container['storm'] = $storm;

        return $this;
    }

    /**
     * Gets racer
     *
     * @return \Lichess\Model\PuzzleModePerf|null
     */
    public function getRacer()
    {
        return $this->container['racer'];
    }

    /**
     * Sets racer
     *
     * @param \Lichess\Model\PuzzleModePerf|null $racer racer
     *
     * @return self
     */
    public function setRacer($racer)
    {
        if (is_null($racer)) {
            throw new \InvalidArgumentException('non-nullable racer cannot be null');
        }
        $this->container['racer'] = $racer;

        return $this;
    }

    /**
     * Gets streak
     *
     * @return \Lichess\Model\PuzzleModePerf|null
     */
    public function getStreak()
    {
        return $this->container['streak'];
    }

    /**
     * Sets streak
     *
     * @param \Lichess\Model\PuzzleModePerf|null $streak streak
     *
     * @return self
     */
    public function setStreak($streak)
    {
        if (is_null($streak)) {
            throw new \InvalidArgumentException('non-nullable streak cannot be null');
        }
        $this->container['streak'] = $streak;

        return $this;
    }

    /**
     * Gets tournaments
     *
     * @return \Lichess\Model\UserActivityTournaments|null
     */
    public function getTournaments()
    {
        return $this->container['tournaments'];
    }

    /**
     * Sets tournaments
     *
     * @param \Lichess\Model\UserActivityTournaments|null $tournaments tournaments
     *
     * @return self
     */
    public function setTournaments($tournaments)
    {
        if (is_null($tournaments)) {
            throw new \InvalidArgumentException('non-nullable tournaments cannot be null');
        }
        $this->container['tournaments'] = $tournaments;

        return $this;
    }

    /**
     * Gets practice
     *
     * @return \Lichess\Model\UserActivityPracticeInner[]|null
     */
    public function getPractice()
    {
        return $this->container['practice'];
    }

    /**
     * Sets practice
     *
     * @param \Lichess\Model\UserActivityPracticeInner[]|null $practice practice
     *
     * @return self
     */
    public function setPractice($practice)
    {
        if (is_null($practice)) {
            throw new \InvalidArgumentException('non-nullable practice cannot be null');
        }
        $this->container['practice'] = $practice;

        return $this;
    }

    /**
     * Gets simuls
     *
     * @return string[]|null
     */
    public function getSimuls()
    {
        return $this->container['simuls'];
    }

    /**
     * Sets simuls
     *
     * @param string[]|null $simuls simuls
     *
     * @return self
     */
    public function setSimuls($simuls)
    {
        if (is_null($simuls)) {
            throw new \InvalidArgumentException('non-nullable simuls cannot be null');
        }
        $this->container['simuls'] = $simuls;

        return $this;
    }

    /**
     * Gets correspondence_moves
     *
     * @return \Lichess\Model\UserActivityCorrespondenceMoves|null
     */
    public function getCorrespondenceMoves()
    {
        return $this->container['correspondence_moves'];
    }

    /**
     * Sets correspondence_moves
     *
     * @param \Lichess\Model\UserActivityCorrespondenceMoves|null $correspondence_moves correspondence_moves
     *
     * @return self
     */
    public function setCorrespondenceMoves($correspondence_moves)
    {
        if (is_null($correspondence_moves)) {
            throw new \InvalidArgumentException('non-nullable correspondence_moves cannot be null');
        }
        $this->container['correspondence_moves'] = $correspondence_moves;

        return $this;
    }

    /**
     * Gets correspondence_ends
     *
     * @return \Lichess\Model\UserActivityCorrespondenceEnds|null
     */
    public function getCorrespondenceEnds()
    {
        return $this->container['correspondence_ends'];
    }

    /**
     * Sets correspondence_ends
     *
     * @param \Lichess\Model\UserActivityCorrespondenceEnds|null $correspondence_ends correspondence_ends
     *
     * @return self
     */
    public function setCorrespondenceEnds($correspondence_ends)
    {
        if (is_null($correspondence_ends)) {
            throw new \InvalidArgumentException('non-nullable correspondence_ends cannot be null');
        }
        $this->container['correspondence_ends'] = $correspondence_ends;

        return $this;
    }

    /**
     * Gets follows
     *
     * @return \Lichess\Model\UserActivityFollows|null
     */
    public function getFollows()
    {
        return $this->container['follows'];
    }

    /**
     * Sets follows
     *
     * @param \Lichess\Model\UserActivityFollows|null $follows follows
     *
     * @return self
     */
    public function setFollows($follows)
    {
        if (is_null($follows)) {
            throw new \InvalidArgumentException('non-nullable follows cannot be null');
        }
        $this->container['follows'] = $follows;

        return $this;
    }

    /**
     * Gets studies
     *
     * @return \Lichess\Model\UserActivityTournamentsBestInnerTournament[]|null
     */
    public function getStudies()
    {
        return $this->container['studies'];
    }

    /**
     * Sets studies
     *
     * @param \Lichess\Model\UserActivityTournamentsBestInnerTournament[]|null $studies studies
     *
     * @return self
     */
    public function setStudies($studies)
    {
        if (is_null($studies)) {
            throw new \InvalidArgumentException('non-nullable studies cannot be null');
        }
        $this->container['studies'] = $studies;

        return $this;
    }

    /**
     * Gets teams
     *
     * @return \Lichess\Model\UserActivityTeamsInner[]|null
     */
    public function getTeams()
    {
        return $this->container['teams'];
    }

    /**
     * Sets teams
     *
     * @param \Lichess\Model\UserActivityTeamsInner[]|null $teams teams
     *
     * @return self
     */
    public function setTeams($teams)
    {
        if (is_null($teams)) {
            throw new \InvalidArgumentException('non-nullable teams cannot be null');
        }
        $this->container['teams'] = $teams;

        return $this;
    }

    /**
     * Gets posts
     *
     * @return \Lichess\Model\UserActivityPostsInner[]|null
     */
    public function getPosts()
    {
        return $this->container['posts'];
    }

    /**
     * Sets posts
     *
     * @param \Lichess\Model\UserActivityPostsInner[]|null $posts posts
     *
     * @return self
     */
    public function setPosts($posts)
    {
        if (is_null($posts)) {
            throw new \InvalidArgumentException('non-nullable posts cannot be null');
        }
        $this->container['posts'] = $posts;

        return $this;
    }

    /**
     * Gets patron
     *
     * @return \Lichess\Model\UserActivityPatron|null
     */
    public function getPatron()
    {
        return $this->container['patron'];
    }

    /**
     * Sets patron
     *
     * @param \Lichess\Model\UserActivityPatron|null $patron patron
     *
     * @return self
     */
    public function setPatron($patron)
    {
        if (is_null($patron)) {
            throw new \InvalidArgumentException('non-nullable patron cannot be null');
        }
        $this->container['patron'] = $patron;

        return $this;
    }

    /**
     * Gets stream
     *
     * @return bool|null
     */
    public function getStream()
    {
        return $this->container['stream'];
    }

    /**
     * Sets stream
     *
     * @param bool|null $stream stream
     *
     * @return self
     */
    public function setStream($stream)
    {
        if (is_null($stream)) {
            throw new \InvalidArgumentException('non-nullable stream cannot be null');
        }
        $this->container['stream'] = $stream;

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


